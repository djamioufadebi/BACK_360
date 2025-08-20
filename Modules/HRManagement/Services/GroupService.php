<?php

namespace Modules\HRManagement\Services;

use Exception;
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

            $group = $this->groupRepository->createGroup($data);
            if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
                $this->addEmployeeToGroup($group->id, $data['employee_uuids']);
            }
            return $group->load('employees');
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
            if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
                $this->removeEmployeeFromGroup($group->id, $data['employee_uuids']);
            }
            $group->update($data);
            if (isset($data['employee_uuids']) && !empty($data['employee_uuids'])) {
                $this->addEmployeeToGroup($group->id, $data['employee_uuids']);
            }
            return $group->load('employees');
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la mise à jour du groupe: ' . $e->getMessage());
            throw $e;
        }
    }


    public function deleteGroup($id)
    {
        try {
            $group = $this->groupRepository->findGroupById($id);
            $group->employees()->detach();
            $group->delete();
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la suppression du groupe: ' . $e->getMessage());
            throw $e;
        }
    }

    public function findEmployeeIds(array $employeeUuids)
    {
        try {
            $employees = Employee::whereIn('uuid', $employeeUuids)->get();
            if ($employees->count() != count($employeeUuids)) {
                throw new Exception('Un ou plusieurs employés non trouvés.');
            }
            return $employees->pluck('id')->toArray();
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des identifiants des employés: ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les identifiants des employés.');
        }
    }


    public function addEmployeeToGroup($groupId, $employeeUuid)
    {
        try {
            $group = $this->groupRepository->findGroupById($groupId);
            $employeeId = $this->findEmployeeIds($employeeUuid);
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


    public function removeEmployeeFromGroup($groupId, $employeeUuid)
    {
        try {
            $group = $this->groupRepository->findGroupById($groupId);
            $employeeId = $this->findEmployeeIds($employeeUuid);
            if (!$group->employees()->where('employee_id', $employeeId)->exists()) {
                throw new \Exception('L\'employé n\'est pas dans ce groupe.', Response::HTTP_NOT_FOUND);
            }
            $group->employees()->detach($employeeId);
            return $group->load('employees');
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la suppression de l\'employé du groupe: ' . $e->getMessage());
            throw $e;
        }
    }

    public function removeEmployeesFromGroup($groupId, $employeeUuids)
    {
        try {
            $group = $this->groupRepository->findGroupById($groupId);
            $employeeIds = $this->findEmployeeIds($employeeUuids);
            if (!$group->employees()->where('employee_id', $employeeIds)->exists()) {
                throw new \Exception('L\'employé n\'est pas dans ce groupe.', Response::HTTP_NOT_FOUND);
            }
            $group->employees()->detach($employeeIds);
            return $group->load('employees');
        } catch (\Throwable $e) {
            Log::error('Service : Erreur lors de la suppression des employés du groupe: ' . $e->getMessage());
            throw $e;
        }
    }
}
