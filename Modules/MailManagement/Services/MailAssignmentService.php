<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\MailManagement\Repositories\Eloquent\MailAssignmentRepository;

class MailAssignmentService 
{
    public function __construct(protected MailAssignmentRepository $assignment_repository){}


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
        return $assignment->load(['mailItem', 'assignedTo']);
    }

    public function updateAssignment(MailItem $mail, MailAssignment $assignment, array $data): MailAssignment
    {
        $assignment = $this->assignment_repository->update($mail, $assignment, $data);
        if (isset($data['assigned_to']) && !empty($data['assigned_to'])) {
            $data['assigned_to'] = $data['assigned_to']; // Mise à jour directe de la colonne
        }
        return $assignment->load(['mailItem', 'assignedTo']);
    }

    public function deleteAssignment(MailItem $mail, MailAssignment $assignment): bool
    {
        if (isset($assignment->assignedTo)) {
            $assignment->assignedTo()->dissociate(); 
        }
        return $this->assignment_repository->delete($mail, $assignment);
    }

    public function getAssignmentByMailId(int $mailId): ?MailAssignment
    {
        $assignment = $this->assignment_repository->findByMailId($mailId);
        return $assignment;
    }
}