<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Support\Facades\DB;
use Modules\TaskManagement\Entities\Task;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

class TaskStatRepository
{


    public function getTasksStats($user, array $options = []): array
    {
        $limit = (int) ($options['limit'] ?? config('dashboard.latest_limit', 10));

        // Récupération sécurisée de l'employé
        $employee = $user->target()->withTrashed()->first();
        $employeeId = $employee->id;
        $departmentId = $employee?->department_id;
        $departmentIds = $this->getDepartmentTreeIds($departmentId);

        //recuperer tous les user_id des employés de ces departementsFilsIds
        $employeeDpartmentIds = Employee::whereIn('department_id', $departmentIds)->pluck('id')->toArray();

        $hasEntityView = $user->hasPermissionTo('view_entity_plannings');

        // 1- les stats personnelles (de l'utilisateur connecté)
        $personalQuery = Task::query()->whereHas('assignees', function ($q) use ($employeeId) {
            $q->where('employee_id', $employeeId);
        });

        // $personal = $this->computeStats($personalQuery, $limit);
        $personal = $this->computeStats($personalQuery, $employeeId, $limit);


        // 2. les stats de départements (si permission)
        if ($hasEntityView) {
            $departmentQuery = Task::query()->whereHas('assignees', function ($q) use ($employeeDpartmentIds) {
                $q->whereIn('employee_id', $employeeDpartmentIds);
            });
            // $department = $this->computeStats($departmentQuery, $limit);
            $department = $this->computeStats($departmentQuery, $employeeId, $limit);

            $globalQuery = Task::query()->distinct()
                ->where(function ($q) use ($employeeId, $employeeDpartmentIds) {
                    $q->whereHas('assignees', function ($subQuery) use ($employeeId) {
                        $subQuery->where('employee_id', $employeeId);
                    })
                        ->orWhereHas('assignees', function ($subQuery) use ($employeeDpartmentIds) {
                            $subQuery->whereIn('employee_id', $employeeDpartmentIds);
                        });
                });

            $global = $this->computeGlobalStats($globalQuery, $employeeId, $limit);

            // $global = $this->computeGlobalStats($globalQuery, $limit);
        } else {
            $department = $this->zeroStats($limit);

            $globalQuery = $personalQuery;
            $global = $this->computeGlobalStats($globalQuery, $employeeId, $limit);
        }

        return [
            'view_entity' => $hasEntityView,

            'my_tasks' => [
                'total'        => $personal['total'],
                'completed'    => $personal['completed'],
                'pending'      => $personal['pending'],
                'overdue'      => $personal['overdue'],
                'pending_overdue' => $personal['pending_overdue'],
                'completed_overdue' => $personal['completed_overdue'],
                'latest'       => $personal['latest'],
            ],

            // Tâches de ton département + fils
            'department_tasks' => $department ? [
                'total'        => $department['total'],
                'completed'    => $department['completed'],
                'pending'      => $department['pending'],
                'overdue'      => $department['overdue'],
                'pending_overdue' => $department['pending_overdue'],
                'completed_overdue' => $department['completed_overdue'],
                'latest'       => $department['latest'],
            ] : null,
            // Vue globale 
            'global' => $global,
        ];
    }

    private function computeStats($query, int $employeeId, int $limit): array
    {
        if (!$query || !$employeeId) {
            return $this->zeroStats($limit);
        }

        // On force les tâches uniques dès le départ
        $baseQuery = (clone $query)->distinct()->select('tasks.*');

        $total     = $baseQuery->count();
        $completed = $baseQuery->clone()->where('is_completed', true)->count();
        $pending   = $baseQuery->clone()->where('status', 'pending')->count();

        //en cours mais en retard
       $pending_overdue   = $baseQuery->clone()->where('status', 'pending')->where('due_on', '<', now())->count();

        $overdue   = $baseQuery->clone()
            ->where('is_completed', false)
            ->whereNotNull('due_on')
            ->where('due_on', '<', now())
            ->count();

        $completed_overdue = $baseQuery->clone()
            ->where('is_completed', true)
            ->whereNotNull('due_on')
            ->whereColumn('due_on', '<', 'completed_at')
            ->count();

        $latest = $baseQuery->clone()
            ->whereHas('assignees', fn($q) => $q->where('employee_id', $employeeId))
            ->select('tasks.uuid', 'tasks.name', 'tasks.status', 'tasks.due_on', 'tasks.is_completed', 'tasks.created_at')
            ->latest('tasks.created_at')
            ->take($limit)
            ->get();

        return compact('total', 'completed', 'pending', 'pending_overdue', 'overdue', 'completed_overdue',  'latest');
    }

    private function computeGlobalStats($query, int $employeeId, int $limit): array
    {
        $stats = $this->computeStats($query, $employeeId, $limit);
        return [
            'total_tasks'     => $stats['total'],
            'completed_tasks' => $stats['completed'],
            'pending_tasks'   => $stats['pending'],
            'pending_overdue_tasks'   => $stats['pending_overdue'],
            'overdue_tasks'   => $stats['overdue'],
            'completed_overdue_tasks'   => $stats['completed_overdue'],
            'latest_tasks'    => $stats['latest'],
        ];
    }

    private function zeroStats(int $limit): array
    {
        return [
            'total'     => 0,
            'completed' => 0,
            'pending'   => 0,
            'overdue'   => 0,
            'pending_overdue' => 0,
            'completed_overdue' => 0,
            'latest'    => [],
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
}
