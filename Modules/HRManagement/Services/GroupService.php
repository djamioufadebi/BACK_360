<?php

namespace Modules\HRManagement\Services;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Group;

use Modules\HRManagement\Entities\Employee;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Eloquent\GroupRepository;

class GroupService
{
    public function __construct(protected GroupRepository $groupRepository) {}


    public function getAllGroups(Request $request): AnonymousResourceCollection
    {
        return $this->groupRepository->all($request);
    }


    public function createGroup(array $data): Group
    {
        $group = $this->groupRepository->create($data);
        return $group;
    }


    public function updateGroup(Group $group, array $data): Group
    {
        $group->update($data);
        return $group;
    }


    public function deleteGroup(Group $group): bool
    {
        return $group->delete();
    }

    /*public function findEmployeeIds(array $employeeUuids)
    {
        $employees = Employee::whereIn('uuid', $employeeUuids)->get();
        if ($employees->count() != count($employeeUuids)) {
            throw new Exception('Un ou plusieurs employés non trouvés.');
        }
        return $employees->pluck('id')->toArray();
    }*/


    /*public function addEmployeeToGroup($groupId, $employeeUuid)
    {
        $group = $this->groupRepository->findById($groupId);
        $employeeId = $this->findEmployeeIds($employeeUuid);
        if ($group->employees()->where('employee_id', $employeeId)->exists()) {
            throw new \Exception('L\'employé est déjà dans ce groupe.', Response::HTTP_UNPROCESSABLE_ENTITY);
        }
        $group->employees()->attach($employeeId);
        return $group->load('employees');
    }


    public function removeEmployeeFromGroup($groupId, $employeeUuid)
    {
        $group = $this->groupRepository->findById($groupId);
        $employeeId = $this->findEmployeeIds($employeeUuid);
        if (!$group->employees()->where('employee_id', $employeeId)->exists()) {
            throw new \Exception('L\'employé n\'est pas dans ce groupe.', Response::HTTP_NOT_FOUND);
        }
        $group->employees()->detach($employeeId);
        return $group->load('employees');
    }

    public function removeEmployeesFromGroup($groupId, $employeeUuids)
    {
        $group = $this->groupRepository->findById($groupId);
        $employeeIds = $this->findEmployeeIds($employeeUuids);
        if (!$group->employees()->where('employee_id', $employeeIds)->exists()) {
            throw new \Exception('L\'employé n\'est pas dans ce groupe.', Response::HTTP_NOT_FOUND);
        }
        $group->employees()->detach($employeeIds);
        return $group->load('employees');
    }*/
}
