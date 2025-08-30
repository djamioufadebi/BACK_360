<?php

namespace Modules\MailManagement\Services;

use Modules\MailManagement\Repositories\Eloquent\MailAssignmentRepository;
use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MailAssignmentService 
{
    public function __construct(protected MailAssignmentRepository $assignment_repository){}

    public function getAll(Request $request)
    {
        return $this->assignment_repository->all($request);
    }

    public function getAssignmentById(MailAssignment $assignment): MailAssignment
    {
        $assignment = $this->assignment_repository->findById($assignment->id);
        if (!$assignment) {
           throw new ModelNotFoundException('Affectation non trouvée');
        }
        return $assignment; 
    }

    public function createAssignment(array $data): MailAssignment
    {
        return $this->assignment_repository->create($data);
    }

    public function updateAssignment(MailAssignment $assignment, array $data): MailAssignment
    {
        return $this->assignment_repository->update($assignment, $data);
    }

    public function deleteAssignment(MailAssignment $assignment): bool
    {
        return $this->assignment_repository->delete($assignment);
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