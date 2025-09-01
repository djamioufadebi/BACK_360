<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailAssignment;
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
        //verifier si le mail est déjà affecter une fois
        $existing_assignment = $this->assignment_repository->findByMailId($mail->id);
        if ($existing_assignment) {
            throw new ModelNotFoundException('Le mail est déjà affecté');
        }
        $assignment = $this->assignment_repository->create($data, $mail);
        return $assignment;
    }

    public function updateAssignment(MailItem $mail, MailAssignment $assignment, array $data): MailAssignment
    {
        $assignment = $this->assignment_repository->update($mail, $assignment, $data);
        if(isset($data['assigned_to']) && !empty($data['assigned_to'])) {
            $assignment->recipients()->sync($data['assigned_to']);
        }
        return $assignment;
    }

    public function deleteAssignment(MailItem $mail, MailAssignment $assignment): bool
    {
        $assignment->recipients()->detach();
        return $this->assignment_repository->delete($mail, $assignment);
    }

    public function getAssignmentByMailId(int $mailId): MailAssignment
    {
        $assignment = $this->assignment_repository->findByMailId($mailId);
        if (!$assignment) {
           throw new ModelNotFoundException('Affectation non trouvée');
        }
        return $assignment; 
    }
}