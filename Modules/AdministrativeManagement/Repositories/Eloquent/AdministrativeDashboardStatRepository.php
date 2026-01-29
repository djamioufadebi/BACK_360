<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Enums\EventType;
use Modules\AdministrativeManagement\Entities\Announce;
use Modules\AdministrativeManagement\Enums\EventStatus;
use Modules\AdministrativeManagement\Entities\ServiceNote;

class AdministrativeDashboardStatRepository 
{

    public function getDashboardStats(User $user, array $options = []): array
    {
        $limit = (int) ($options['limit'] ?? 10);

        $employee = $user->target()->withTrashed()->first();
        if (!$employee) {
            return $this->zeroStats();
        }

        $employeeId   = $employee->id;
        $departmentId = $employee->department_id;

        $departmentIds = $this->getDepartmentTreeIds($departmentId);
        $employeeIds   = Employee::whereIn('department_id', $departmentIds)->pluck('id');

        $canViewEntity = $user->hasPermissionTo('view_private_entity_events');

        // EVENTS
        $eventsQuery = $this->eventQuery()
            ->where(function (Builder $query) use ($employeeId, $employeeIds, $canViewEntity) {
                $query->whereHas('recipients', function ($query) use ($employeeId) {
                    $query->where('employee_id', $employeeId);
                });

                if ($canViewEntity) {
                    $query->orWhereHas('recipients', function ($query) use ($employeeIds) {
                        $query->whereIn('employee_id', $employeeIds);
                    });
                }
            });

        $eventsCount = (clone $eventsQuery)->count();

        // $nextEvents = (clone $eventsQuery)
        //     ->limit($limit)
        //     ->get([
        //         'uuid',
        //         'title',
        //         'created_at',
        //         'location',
        //         'type',
        //         'type_label' => EventType::getLabel('type'),
        //         'status',
        //         'status_label' => EventStatus::getLabel('status'),
        //         'description',
        //         'agenda_items',
        //         'subject',
        //         'agenda',
        //         'observation',
        //         'external_participant',
        // ]);

        //fitrer par date :de la plus recente decroissantes
        $nextEvents = $eventsQuery->orderBy('created_at', 'desc')->limit($limit)->get()->map(
            function (Event $event) {
                return $this->formatEventForDashboard($event);
            }
        );


        // ANNOUNCES
        $announcesCount = $this->announceQuery()
            ->where(function (Builder $query) use ($departmentIds) {
                $query->orWhereJsonContains('target_departments', $departmentIds);
            })
            ->count();

        // SERVICE NOTES
        $serviceNotesCount = $this->serviceNoteQuery()
            ->whereHas('recipients', function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->count();

        return [
            'view_entity'         => $canViewEntity,

            'events_count'        => $eventsCount,
            'next_events'         => $nextEvents,

            'announces_count'     => $announcesCount,
            'service_notes_count' => $serviceNotesCount,
        ];
    }

    private function formatEventForDashboard(Event $event): array
    {
        return [
            'uuid'         => $event->uuid,
            'title'        => $event->title,
            'subject'      => $event->subject,
            'type'         => $event->type,
            'type_label'   => EventType::getLabel($event->type),
            'status'       => $event->status,
            'status_label' => EventStatus::getLabel($event->status),
            'location'     => $event->location,
            'description'  => $event->description,
            'observation'  => $event->observation,
            'created_at'   => $event->created_at?->format('Y-m-d H:i:s'),
        ];
    }


    private function zeroStats(): array
    {
        return [
            'events_count' => 0,
            'next_events' => collect(),
            'announces_count' => 0,
            'service_notes_count' => 0,
            'view_entity' => false,
        ];
    }

    private function getDepartmentTreeIds(int $departmentId): array
    {
        $ids = [$departmentId];
        $children = Department::where('parent_id', $departmentId)->pluck('id')->toArray();

        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getDepartmentTreeIds($childId));
        }
        return array_unique($ids);
    }


    public function getVisibleEvents()
    {
        return $this->eventQuery()->get();
    }

    public function getVisibleAnnounces()
    {
        return $this->announceQuery()->get();
    }

    public function getVisibleServiceNotes()
    {
        return $this->serviceNoteQuery()->get();
    }


    private function eventQuery(): Builder
    {
        return Event::query()
            ->where('is_published', true)
            ->where('is_archived', false)
            ->where('is_cancelled', false);
    }

    private function announceQuery(): Builder
    {
        return Announce::query()
            ->where('is_active', true)
            ->where('is_published', true)
            ->where('is_archived', false);
    }

    private function serviceNoteQuery(): Builder
    {
        return ServiceNote::query()
            ->where('is_active', true)
            ->where('is_published', true)
            ->where('is_cancelled', false);
    }




}
