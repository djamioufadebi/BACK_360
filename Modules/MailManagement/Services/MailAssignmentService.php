<?php

namespace Modules\MailManagement\Services;

use Cmixin\BusinessTime;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\HRManagement\Entities\Group;
use App\Exceptions\BusinessRuleException;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Enums\MailActionType;
use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\MailManagement\Jobs\SendDeadlineReminderJob;
use Modules\MailManagement\Emails\MailAssignedNotification;
use Modules\HRManagement\Repositories\Eloquent\DepartmentRepository;
use Modules\MailManagement\Repositories\Eloquent\MailAssignmentRepository;

class MailAssignmentService
{
    public function __construct(protected MailAssignmentRepository $assignment_repository, protected MailHistoryLogService $history_log_service, protected DepartmentRepository $department_repository) {}

    public function getAllEmployeeIds(): array
    {
        return Employee::pluck('id')->toArray();
    }

    // private function addBusinessHours(int $hours, ?Carbon $base = null): Carbon
    // {
    //     if($base) {
    //         $base = $base->copy();
    //     }
    //     else {
    //         $base = now()->copy();
    //     }

    //     // Si on est hors heures ouvrées, la librairie avance automatiquement au prochain slot ouvré
    //     return $base->addBusinessHours($hours);
    // }

    // private function computeAssignmentDeadlineFromNature(MailItem $mail, ?int $overrideSlaHours = null, ?Carbon $base = null): Carbon
    // {
    //     if (!empty($overrideSlaHours) && $overrideSlaHours > 0) {
    //         $hours = $overrideSlaHours;
    //     }
    //     else {
    //         $hours = $mail->mailNature->default_sla_hours ?? 24;
    //     }

    //     return $this->addBusinessHours((int) $hours, $base);
    // }

    // // Méthode principale pour déterminer la deadline
    // private function determineDeadline(?int $delayHours, MailItem $mail): Carbon
    // {
    //     if (!empty($delayHours) && $delayHours > 0) {
    //         return $this->addBusinessHours($delayHours);
    //     }
    //     // Fallback sur le SLA du type de courrier
    //     return $this->computeAssignmentDeadlineFromNature($mail, $delayHours);
    // }

    
    // /**
    //  * Calcule une deadline en ajoutant X heures à maintenant.
    //  * Version simple (heures brutes) (à modifier plus tard vers heures ouvrées si besoin).
    //  */
    private function calculateDeadlineFromHours(int $hours): Carbon
    {
        return now()->copy()->addHours($hours);
    }

    private function computeAssignmentDeadlineFromNature(MailItem $mail, ?int $overrideSlaHours = null, ?Carbon $base = null): Carbon
    {
        
        if ($overrideSlaHours !== null) {
            $hours = $overrideSlaHours;
        } elseif ($mail->mailNature) {
            $hours = $mail->mailNature->default_sla_hours;
        } else {
            $hours = 24;
        }

        return $base->copy()->addHours((int) $hours);
    }

    private function calculateDeadline(int $delayHours): Carbon
    {
        // calcule le delai de traitement en fonction de la valeur de delay_hours : deadline = delay_hours + now()
        $deadline = now()->copy()->addHours((int) $delayHours);

        return $deadline;
    }

    private function determineDeadline(?int $delayHours): Carbon
    {
        // délai manuel saisi par l'utilisateur
        if (!empty($delayHours) && $delayHours > 0) {
            return $this->calculateDeadline($delayHours);
        }

        //par defaut
        return $this->calculateDeadline(24);
    }

    public function createAssignment(array $data, MailItem $mail): MailAssignment
    {
        return DB::transaction(function () use ($data, $mail) {

            // validation basique des données
            $data['delay_hours'] = $data['delay_hours'] ?? null;
            $data['sla_hours'] = $data['sla_hours'] ?? null;

            // Calcul de la deadline
            if (!empty($data['delay_hours'])) {
                $data['deadline'] = $this->determineDeadline($data['delay_hours']);
            }

            $assignment = $this->assignment_repository->create($data, $mail);

            // Le cas des employés
            if (isset($data['employees']) && ! empty($data['employees'])) {
                $assignment->employees()->attach($data['employees']);
            }
            // Le cas des départements
            if (isset($data['departments']) && ! empty($data['departments'])) {
                // verifier si les departements ont des responsables avant de les attacher
                foreach ($data['departments'] as $department_id) {
                    $department = $this->department_repository->findById($department_id);
                    if (! $department->responsible) {
                        throw new BusinessRuleException('Le département '.$department->name.' n\'a pas de responsable');
                    }
                }
                $assignment->departments()->attach($data['departments']);
            }
            // Le cas des groupes
            if (isset($data['groups']) && ! empty($data['groups'])) {
                $assignment->groups()->attach($data['groups']);
            }
            // reference_code et/ou mail_date
            if (isset($data['reference_code']) || isset($data['mail_date'])) {
                $mail->update(array_filter([
                    'reference_code' => $data['reference_code'] ?? null,
                    'mail_date' => $data['mail_date'] ?? null,
                ]));
            }

            $mail->update(['status' => 'assigned']);

            // Envoi de la notification de l'affectation
            $this->sendAssignmentNotifications($assignment);

            // Log the assignment action
            $this->logAssignmentCreation($assignment);

            // Envoyer les notifications, planifier les rappels et logger l'action
            $this->scheduleDeadlineReminders($assignment);

            return $assignment->load(['employees', 'departments', 'mailItem']);
        });
    }

    public function forwardAssignment(MailAssignment $parentAssignment, array $data): MailAssignment
    {
        return DB::transaction(function () use ($parentAssignment, $data) {
            // recuperer l'affectation parente
            // Recalculer le deadline en fonction de la valeur de delay_hours
            $childAssignmentData = [
                'mail_id' => $parentAssignment->mail_id,
                'parent_id' => $parentAssignment->id,
                'instructions' => $data['instructions'] ?? $parentAssignment->instructions,
                'deadline' => $data['deadline'] ?? $this->calculateDeadlineFromHours($data['delay_hours']),
                'priority' => $data['priority'] ?? $parentAssignment->priority,
            ];

            $childAssignment = $this->assignment_repository->forwardAssignment($childAssignmentData, $parentAssignment);

            // Assigner les nouveaux employés/départements à l'affectation enfant
            if (! empty($data['employees'])) {
                $childAssignment->employees()->attach($data['employees']);
            }
            if (! empty($data['departments'])) {
                $childAssignment->departments()->attach($data['departments']);
            }
            if (! empty($data['groups'])) {
                $childAssignment->groups()->attach($data['groups']);
            }
            // Mettre à jour les statuts
            $parentAssignment->update(['status' => 'assigned']);
            $parentAssignment->mailItem->update(['status' => 'assigned']);

            // calcule deadline si manquant
            if (empty($childAssignmentData['deadline'])) {
                $mail = $parentAssignment->mailItem;
                $childAssignmentData['deadline'] = $this->computeAssignmentDeadlineFromNature(
                    $mail,
                    $data['sla_hours'] ?? null
                );
            }
            // Charger les relations pour la notification et le log
            $childAssignment->load(['employees', 'departments', 'mailItem', 'parent']);
            $this->sendAssignmentNotifications($childAssignment);

            return $childAssignment->fresh();
        });
    }

    public function updateAssignment(MailItem $mail, MailAssignment $assignment, array $data): MailAssignment
    {

        return DB::transaction(function () use ($mail, $assignment, $data) {
            $assignment = $this->assignment_repository->update($mail, $assignment, $data);
            if (isset($data['employees']) && ! empty($data['employees'])) {
                $assignment->employees()->sync($data['employees']);
            }
            if (isset($data['departments']) && ! empty($data['departments'])) {
                $assignment->departments()->sync($data['departments']);
            }
            if (isset($data['groups']) && ! empty($data['groups'])) {
                $assignment->groups()->sync($data['groups']);
            }
            // Log the reassignment action
            $this->logAssignmentUpdate($assignment);

            // Envoi de la notification de la reaffectation
            if ($assignment->wasChanged('employees') || $assignment->wasChanged('departments') || $assignment->wasChanged('groups')) {
                $this->sendNewAssignmentNotification($assignment);
            }

            // Re-planification si changement de délai
            if ($assignment->wasChanged('deadline')) {
                // Annuler les anciens d'abord
                $this->cancelDeadlineReminders($assignment);
                // Planifier les nouveaux
                $this->scheduleDeadlineReminders($assignment);
            }

            return $assignment->load(['employees', 'departments.responsible', 'mailItem']);
        });
    }

    private function sendAssignmentNotifications(MailAssignment $assignment): void
    {
        $uniqueRecipients = $this->collectRecipients($assignment);

        // envoi en file (recommandé). Si tu veux du synchrone, remplace ->queue par ->send
        foreach ($uniqueRecipients as $employee) {
            Mail::to($employee->email)->send(new MailAssignedNotification($assignment, $employee));
        }
    }

    private function collectRecipients(MailAssignment $assignment): Collection
    {
        $assignment->loadMissing([
            'employees',
            'departments.employees',
            'departments.responsible',
            'groups.employees',
        ]);

        $recipients = collect();

        // 1) employés directement assignés
        $recipients = $recipients->merge($assignment->employees);

        // 2) responsables/fallback des départements
        foreach ($assignment->departments as $department) {
            $person = $this->findPersonToNotifyForDepartment($department);
            if ($person) {
                $recipients->push($person);
            }
        }

        // 3) membres des groupes
        foreach ($assignment->groups as $group) {
            $recipients = $recipients->merge($group->employees);
        }

        return $recipients
            ->filter(fn ($e) => $e && filled($e->email))
            ->unique('id')
            ->values();
    }

    private function findPersonToNotifyForDepartment(Department $department)
    {

        //  S'il n'y a qu'un seul employé dans le département, on le notifie lui.
        if ($department->employees->count() === 1) {
            return $department->employees->first();
        }

        // Sinon, on notifie le responsable officiel du département.
        if ($department->responsible) {
            return $department->responsible;
        }
    }

    private function findPersonToNotifyForGroup(Group $group)
    {
        return $group->employees;
    }

    /**
     * Envoie une notification par email à l'employé concerné.
     * La mise en file d'attente (queue) est gérée par le Mailable.
     */
    private function sendNewAssignmentNotification(MailAssignment $assignment): void
    {
        if ($assignment->employees()->get()->isNotEmpty()) {
            $employeesData = $assignment->employees()->get();
        } elseif ($assignment->processing_group_id) {
            $group = $this->findPersonToNotifyForGroup($assignment->processing_group_id);
            $employeesData = $group;
        } elseif ($assignment->processing_department_id) {
            $employeeDepartment = $this->findPersonToNotifyForDepartment($assignment->processing_department_id);

            $employeesData = $employeeDepartment;
        }

        foreach ($employeesData as $employee) {
            if ($employee->email) {
                Mail::to($employee->email)->send(new MailAssignedNotification($assignment, $employee));
            }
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

        if (! $deadline || $deadline->isPast()) {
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
        if (! $assignment) {
            throw new ModelNotFoundException('Affectation non trouvée');
        }

        return $assignment;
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

    private function logAssignmentCreation(MailAssignment $assignment): void
    {
        $employees = $assignment->employees()->get()->pluck('first_name', 'last_name')->all();
        $departments = $assignment->departments()->get()->pluck('name')->all();
        $groups = $assignment->groups()->get()->pluck('name')->all();

        $toStr = collect([
            count($employees) ? 'Employés: '.implode(', ', $employees) : null,
            count($departments) ? 'Départements: '.implode(', ', $departments) : null,
            count($groups) ? 'Groupes: '.implode(', ', $groups) : null,
        ])->filter()->implode(' | ');

        $this->history_log_service->logAction(
            $assignment->mailItem,
            MailActionType::ASSIGNED->value,
            [
                'assignment_id' => $assignment->id,
                'instructions' => $assignment->instructions,
            ],
            "Courrier affecté. {$toStr}"
        );
    }

    private function logAssignmentUpdate(MailAssignment $assignment): void
    {
        $employees = $assignment->employees()->get()->pluck('first_name', 'last_name')->all();
        $departments = $assignment->departments()->get()->pluck('name')->all();
        $groups = $assignment->groups()->get()->pluck('name')->all();

        $toStr = collect([
            count($employees) ? 'Employés: '.implode(', ', $employees) : null,
            count($departments) ? 'Départements: '.implode(', ', $departments) : null,
            count($groups) ? 'Groupes: '.implode(', ', $groups) : null,
        ])->filter()->implode(' | ');

        $this->history_log_service->logAction(
            $assignment->mailItem,
            MailActionType::REASSIGNED->value,
            ['changes' => $assignment->getChanges()],
            "Affectation mise à jour. {$toStr}"
        );
    }

    public function reAssignMail(MailItem $mail, MailAssignment $assignment, array $data): MailAssignment
    {
        return $this->updateAssignment($mail, $assignment, $data);
    }
}
