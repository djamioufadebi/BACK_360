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
        if (isset($data['employees']) && $data['employees']) {
            $this->addEmployeesToGroup($group, $data['employees']);
        }
        return $group->fresh(['employees']);
    }

    public function updateGroup(Group $group, array $data): Group
    {
        $group->update($data);
        if (isset($data['employees'])) {
            $group->employees()->sync($data['employees']);
        }
        return $group->fresh(['employees']);
    }


    public function deleteGroup(Group $group): bool
    {
        $group->employees()->detach();
        return $group->delete();
    }


    private function addEmployeesToGroup(Group $group, array $employees): Group
    {
        $this->groupRepository->attachEmployees($group, $employees);

        return $group->fresh(['employees']);
    }

    private function removeEmployeesFromGroup(Group $group, array $employees): Group
    {
        $this->groupRepository->detachEmployees($group, $employees);
        return $group->fresh(['employees']);
    }
}
