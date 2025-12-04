<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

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
            })->distinct();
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

            // Tes tâches personnelles
            'my_tasks' => [
                'total'        => $personal['total'],
                'completed'    => $personal['completed'],
                'pending'      => $personal['pending'],
                'overdue'      => $personal['overdue'],
                'latest'       => $personal['latest'],
            ],

            // Tâches de ton département + fils (si permission)
            'department_tasks' => $department ? [
                'total'        => $department['total'],
                'completed'    => $department['completed'],
                'pending'      => $department['pending'],
                'overdue'      => $department['overdue'],
                'latest'       => $department['latest'],
            ] : null,
            // Vue globale 
            'global' => $global,
        ];
    }

    // private function computeStats($query, int $limit): array
    // {
    //     if (!$query) {
    //         return ['total' => 0, 'completed' => 0, 'pending' => 0, 'overdue' => 0, 'latest' => []];
    //     }

    //     // on compte les TÂCHES
    //     $baseQuery = (clone $query)->distinct();

    //     $total     = $baseQuery->count();
    //     $completed = (clone $baseQuery)->where('is_completed', true)->count();
    //     $pending   = $total - $completed;
    //     $overdue   = (clone $baseQuery)
    //         ->where('is_completed', false)
    //         ->whereNotNull('due_on')
    //         ->where('due_on', '<', now())
    //         ->count();

    //     $user = Auth()->user();
    //     $employee = $user->target()->withTrashed()->first();

    //     //assignées à l'utilisateur 
    //     $latest = (clone $baseQuery)
    //         ->join('employee_task', 'tasks.id', '=', 'employee_task.task_id')
    //         ->where('employee_task.employee_id', '=', $employee->id)
    //         ->select('tasks.uuid', 'tasks.name', 'tasks.status', 'tasks.due_on', 'tasks.is_completed', 'tasks.created_at')
    //         ->orderByDesc('tasks.created_at')
    //         ->limit($limit)
    //         ->get();


    //     return compact('total', 'completed', 'pending', 'overdue', 'latest');
    // }

    private function computeStats($query, int $employeeId, int $limit): array
    {
        if (!$query || !$employeeId) {
            return $this->zeroStats($limit);
        }

        // On force les tâches uniques dès le départ
        $baseQuery = (clone $query)->distinct()->select('tasks.*');

        $total     = $baseQuery->count();
        $completed = $baseQuery->clone()->where('is_completed', true)->count();
        $pending   = $total - $completed;

        $overdue   = $baseQuery->clone()
            ->where('is_completed', false)
            ->whereNotNull('due_on')
            ->where('due_on', '<', now())
            ->count();

        // CORRECTION CLÉ : plus de JOIN → on utilise whereHas pour éviter les doublons
        $latest = $baseQuery->clone()
            ->whereHas('assignees', fn($q) => $q->where('employee_id', $employeeId))
            ->select('tasks.uuid', 'tasks.name', 'tasks.status', 'tasks.due_on', 'tasks.is_completed', 'tasks.created_at')
            ->latest('tasks.created_at')
            ->take($limit)
            ->get();

        return compact('total', 'completed', 'pending', 'overdue', 'latest');
    }

    private function computeGlobalStats($query, int $employeeId, int $limit): array
    {
        $stats = $this->computeStats($query, $employeeId, $limit);
        return [
            'total_tasks'     => $stats['total'],
            'completed_tasks' => $stats['completed'],
            'pending_tasks'   => $stats['pending'],
            'overdue_tasks'   => $stats['overdue'],
            'latest_tasks'    => $stats['latest'],
        ];
    }

    // private function computeGlobalStats($query, int $limit): array
    // {
    //     $stats = $this->computeStats($query, $limit);
    //     return [
    //         'total_tasks'     => $stats['total'],
    //         'completed_tasks' => $stats['completed'],
    //         'pending_tasks'   => $stats['pending'],
    //         'overdue_tasks'   => $stats['overdue'],
    //         'latest_tasks'    => $stats['latest'],
    //     ];
    // }

    private function emptyStats(int $limit): array
    {
        return [
            'view_entity' => false,
            'my_tasks' => $this->zeroStats($limit),
            'department_tasks' => $this->zeroStats($limit),
            'global' => $this->zeroStats($limit),
        ];
    }

    private function zeroStats(int $limit): array
    {
        return [
            'total'     => 0,
            'completed' => 0,
            'pending'   => 0,
            'overdue'   => 0,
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
