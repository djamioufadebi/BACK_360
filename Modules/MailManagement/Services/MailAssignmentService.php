<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Enums\MailActionType;
use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\MailManagement\Jobs\SendDeadlineReminderJob;
use Modules\MailManagement\Services\MailHistoryLogService;
use Modules\MailManagement\Emails\MailAssignedNotification;
use Modules\MailManagement\Repositories\Eloquent\MailAssignmentRepository;

class MailAssignmentService 
{
    public function __construct(protected MailAssignmentRepository $assignment_repository, protected MailHistoryLogService $history_log_service){}

    public function getAllEmployeeIds(): array
    {
        return Employee::pluck('id')->toArray();
    }

    public function findDepartmentResponsable($departmentId)
    {
        $department = Department::find($departmentId);
        if (!$department) {
            throw new ModelNotFoundException('Département non trouvé');
        }
        //si c'est un seul employé on le prend comme responsable, sinon on prend le responsable du département
        if ($department->employees->count() == 1) {
            return $department->employees->first();
        }
        else if ($department->responsable) {
            return $department->responsable;
        }
        return null;
    }

    public function sendNotification(MailAssignment $assignment)
    {
        if ($assignment->assigned_to) {
        $employeesData = Employee::whereIn('id', $assignment->assigned_to)->get();
        } elseif ($assignment->processing_department_id) {
            $department = $this->findDepartmentResponsable($assignment->processing_department_id);
            $employeesData = $department;
        }

        foreach ($employeesData as $employee) {
            $emailData = [
                'employee_name' => trim("{$employee->first_name} {$employee->last_name}"),
                'deadline' => $assignment->deadline->format('d/m/Y H:i'),
                'instructions' => $assignment->instructions
            ];

            Mail::to($employee->email)->queue(new MailAssignedNotification($assignment, $emailData));
        }
    }

    /**
     * Envoie une notification par email à l'employé concerné.
     * La mise en file d'attente (queue) est gérée par le Mailable.
     */
    private function sendNewAssignmentNotification(MailAssignment $assignment): void
    {
        if ($assignment->assignedTo && $assignment->assignedTo->email) {
            Mail::to($assignment->assignedTo->email)
                ->queue(new MailAssignedNotification($assignment, $assignment->assignedTo));
        }
    }

    private function cancelDeadlineReminders(MailAssignment $assignment): void
    {
        $jobIds = $assignment->scheduled_reminder_ids;

        if (empty($jobIds)) {
            return;
        }

        // Supprime les jobs de la table `jobs`
        DB::table('jobs')->whereIn('id', $jobIds)->delete();
    }

    private function scheduleDeadlineReminders(MailAssignment $assignment): void
    {
        $deadline = $assignment->deadline;
        $jobIds = []; 

        if (!$deadline || $deadline->isPast()) {
            return;
        }
        // 24 heures avant la deadline
        $reminderTime24h = $deadline->copy()->subDay();
        if ($reminderTime24h->isFuture()) {
            $jobIds[] = SendDeadlineReminderJob::dispatch($assignment)->delay($reminderTime24h);
        }
        // 1 heure avant la deadline
        $reminderTime1h = $deadline->copy()->subHour();
        if ($reminderTime1h->isFuture()) {
            $jobIds[] = SendDeadlineReminderJob::dispatch($assignment)->delay($reminderTime1h);
        }
        // Mise à jour des IDs des jobs planifiés
        $assignment->update(['scheduled_reminder_ids' => $jobIds]);
    }
    
    public function getAllMailAssignments(Request $request)
    {
        return $this->assignment_repository->getAllMailAssignments($request);
    }

    public function getAll(Request $request, MailItem $mail)
    {
        return $this->assignment_repository->all($request, $mail);
    }

    public function getAssignmentById(MailAssignment $assignment): MailAssignment
    {
        $assignment = $this->assignment_repository->findById($assignment->id);
        if (!$assignment) {
           throw new ModelNotFoundException('Affectation non trouvée');
        }
        return $assignment; 
    }

    public function createAssignment(array $data, MailItem $mail): MailAssignment
    {

        $existingAssignment = $this->assignment_repository->findByMailId($mail->id);

        if ($existingAssignment) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Ce courrier est déjà affecté.',
                    'errorsList' => ['mail_id' => ['Ce courrier a déjà une affectation existante.']]
                ], 409) 
            );
        }
        
        $assignment = $this->assignment_repository->create($data, $mail);

        $mail->update(['status' => 'assigned']);

        // Log the assignment action
        $this->history_log_service->logAction(
            $mail,
            MailActionType::ASSIGNED->value,
            [
                'assigned_to_id' => $assignment->assigned_to,
                'instructions' => $assignment->instructions,
            ],
            "Courrier affecté à {$assignment->assignedTo->full_name}."
        );

        // Envoi de la notification de l'affectation
        $this->sendNotification($assignment);
        // Lancement des rappels
        $this->scheduleDeadlineReminders($assignment);

        return $assignment->load(['mailItem', 'assignedTo']);
    }

    public function updateAssignment(MailItem $mail, MailAssignment $assignment, array $data): MailAssignment
    {
        $originalAssigneeId = $assignment->assigned_to;
        $assignment = $this->assignment_repository->update($mail, $assignment, $data);
        if (isset($data['assigned_to']) && !empty($data['assigned_to'])) {
            $data['assigned_to'] = $data['assigned_to']; 
        }

        // Log the reassignment action
        $this->history_log_service->logAction(
            $mail,
            MailActionType::REASSIGNED->value,
            ['changes' => $assignment->getChanges()],
            "L'affectation a été mise à jour. Nouvel agent : {$assignment->assignedTo->full_name}."
        );

        // Envoi de la notification de la reaffectation
        if ($assignment->wasChanged('assigned_to') && $assignment->assigned_to !== $originalAssigneeId) {
            $this->sendNewAssignmentNotification($assignment);
        }

        // Re-planification si changement de délai
        if ($assignment->wasChanged('deadline')) {
            // Annuler les anciens d'abord
            $this->cancelDeadlineReminders($assignment); 
            // Planifier les nouveaux
            $this->scheduleDeadlineReminders($assignment); 
        }
        
        return $assignment->load(['mailItem', 'assignedTo']);

    }

    public function deleteAssignment(MailItem $mail, MailAssignment $assignment): bool
    {
        if (isset($assignment->assignedTo)) {
            $assignment->assignedTo()->dissociate(); 
        }
         // Log the unassignment action
         $this->history_log_service->logAction(
            $mail,
            MailActionType::UNASSIGNED->value,
            ['assignment_id' => $assignment->id, 'assigned_to_id' => $assignment->assigned_to],
            "L'affectation de {$assignment->assignedTo->full_name} a été supprimée."
        );

        // Annuler les rappels planifiés
        $this->cancelDeadlineReminders($assignment);
            
        // Supprimer l'enregistrement de l'affectation
        $deleted = $this->assignment_repository->delete($mail, $assignment);

        // Mettre à jour le statut du courrier parent à "brouillon"
        if ($deleted) {
            $mail->update(['status' => 'draft']);
        }
        
        return $deleted;
    }

    public function getAssignmentByMailId(int $mailId): ?MailAssignment
    {
        $assignment = $this->assignment_repository->findByMailId($mailId);
        return $assignment;
    }
}