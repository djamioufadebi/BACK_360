<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Enums\MailActionType;
use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\MailManagement\Repositories\Eloquent\MailAssignmentRepository;
use Modules\MailManagement\Services\MailHistoryLogService;

class MailAssignmentService 
{
    public function __construct(protected MailAssignmentRepository $assignment_repository, protected MailHistoryLogService $history_log_service){}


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
                    'message' => 'Le mail est déjà affecté.',
                    'errorsList' => ['mail_id' => ['Ce mail a déjà une affectation existante.']]
                ], 409) 
            );
        }

        $assignment = $this->assignment_repository->create($data, $mail);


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

        return $assignment->load(['mailItem', 'assignedTo']);
    }

    public function updateAssignment(MailItem $mail, MailAssignment $assignment, array $data): MailAssignment
    {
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
        return $this->assignment_repository->delete($mail, $assignment);
    }

    public function getAssignmentByMailId(int $mailId): ?MailAssignment
    {
        $assignment = $this->assignment_repository->findByMailId($mailId);
        return $assignment;
    }
}