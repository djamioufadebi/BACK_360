<?php

namespace Modules\HRManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Eloquent\GroupRepository;

class GroupService
{
    protected $groupRepository;


    public function __construct(GroupRepository $groupRepository)
    {
        $this->groupRepository = $groupRepository;
    }


    public function getAllGroups(Request $request): AnonymousResourceCollection
    {
        return $this->groupRepository->getAllGroups($request);
    }


    public function createGroup(array $data)
    {
        try {
            return $this->groupRepository->createGroup($data);
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la création du groupe: ' . $e->getMessage());
            throw new \RuntimeException('Une erreur est survenue lors de la création du groupe.', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    public function findGroupById($id)
    {
        try {
            return $this->groupRepository->findGroupById($id);
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la recherche du groupe: ' . $e->getMessage());
            throw $e;
        }
    }


    public function updateGroup($id, array $data)
    {
        try {
            $group = $this->groupRepository->findGroupById($id);
            $group->update($data);
            return $group;
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la mise à jour du groupe: ' . $e->getMessage());
            throw $e;
        }
    }


    public function deleteGroup($id)
    {
        try {
            $group = $this->groupRepository->findGroupById($id);
            $group->delete();
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la suppression du groupe: ' . $e->getMessage());
            throw $e;
        }
    }


    public function addEmployeeToGroup($groupId, $employeeId)
    {
        try {
            $group = $this->groupRepository->findGroupById($groupId);
            $employee = Employee::findOrFail($employeeId);
            if ($group->employees()->where('employee_id', $employeeId)->exists()) {
                throw new \Exception('L\'employé est déjà dans ce groupe.', Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            $group->employees()->attach($employeeId);
            return $group->load('employees');
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de l\'ajout de l\'employé au groupe: ' . $e->getMessage());
            throw $e;
        }
    }


    public function removeEmployeeFromGroup($groupId, $employeeId)
    {
        try {
            $group = $this->groupRepository->findGroupById($groupId);
            if (!$group->employees()->where('employee_id', $employeeId)->exists()) {
                throw new \Exception('L\'employé n\'est pas dans ce groupe.', Response::HTTP_NOT_FOUND);
            }
            $group->employees()->detach($employeeId);
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la suppression de l\'employé du groupe: ' . $e->getMessage());
            throw $e;
        }
    }


}
