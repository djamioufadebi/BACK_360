<?php

namespace Modules\HRManagement\Services;

use Exception;
use Illuminate\Http\Request;
use Modules\HRManagement\Entities\Group;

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
        if($data['employees']){
            $this->addEmployeesToGroup($group, $data['employees']);
        }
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


    public function addEmployeesToGroup(Group $group, array $employees): Group
    {
        $this->groupRepository->attachEmployees($group, $employees);
        return $group->fresh(['employees']);
    }

    public function removeEmployeesFromGroup(Group $group, array $employees): Group
    {
        $this->groupRepository->detachEmployees($group, $employees);
        return $group->fresh(['employees']);
    }
}
