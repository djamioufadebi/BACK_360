<?php

namespace Modules\HRManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use Modules\HRManagement\Entities\Group;
use Modules\HRManagement\Emails\GroupMail;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Eloquent\GroupRepository;
use Modules\HRManagement\Services\NotificationService;


class GroupService
{
    public function __construct(protected GroupRepository $groupRepository, protected NotificationService $notificationService) {}


    public function getAllGroups(Request $request): AnonymousResourceCollection
    {
        return $this->groupRepository->all($request);
    }

    /**
     * Envoi de notification via le service de notification
     */
    public function sendNotification(Group $group, array $employees, string $action)
    {
        $this->notificationService->sendNotification(
            $group,
            $employees,
            $action,
            GroupMail::class,
            function (array $baseData, $employee, $group) {
                return array_merge($baseData, [
                    'group_name' => $group->name,
                    'description' => $group->description,
                ]);
            }
        );
    }

    public function findEmployees(array $employees): Collection
    {
        $employees = Employee::whereIn('id', $employees)->get();
        return $employees;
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
        $this->sendNotification($group, $employees, 'added');
        $this->groupRepository->attachEmployees($group, $employees);

        return $group->fresh(['employees']);
    }

    private function removeEmployeesFromGroup(Group $group, array $employees): Group
    {
        $this->sendNotification($group, $employees, 'removed');
        $this->groupRepository->detachEmployees($group, $employees);
        return $group->fresh(['employees']);
    }
}
