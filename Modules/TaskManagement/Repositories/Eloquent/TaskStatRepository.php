<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Modules\TaskManagement\Entities\Task;
use Modules\HRManagement\Entities\Department;

class TaskStatRepository
{


    public function getTasksStats($user, array $options = []): array
    {
        $limit = (int) ($options['limit'] ?? config('dashboard.latest_limit', 10));

        // Récupération sécurisée de l'employé
        $employee = $user->target()->withTrashed()->first();
        if (!$employee || !$employee->department_id) {
            return $this->emptyStats($limit);
        }

        $employeeId = $employee->id;
        $hasEntityView = $user->hasPermissionTo('view_entity_plannings');

        // 2. Arbre des départements (si permission)
        if ($hasEntityView) {
            $departmentTreeIds = $this->getDepartmentTreeIds($employee->department_id);
        } else {
            $departmentTreeIds = [$employee->department_id];
        }

        // Tâches PERSONNELLES (assignées directement à l'utilisateur)
        $personalQuery = Task::query()
            ->whereHas('assignees', fn($q) => $q->where('employee_id', $employeeId));

        // Tâches du DÉPARTEMENT + fils (uniquement si permission)
        if ($hasEntityView) {
            $departmentQuery = Task::query();
            $departmentQuery->whereHas('assignees', function ($q) use ($departmentTreeIds) {
                $q->whereIn('department_id', $departmentTreeIds);
            });
        } else {
            // Renvoie les données avec les valeurs 0, au lieu de null, pour le front-end
            $department = $this->zeroStats($limit);
        }

        // Stats personnelles
        $personal = $this->computeStats($personalQuery, $limit);

        // Stats départementales (seulement si permission
        if ($hasEntityView) {
            $department = $this->computeStats($departmentQuery, $limit);
        } else {
            $department = null;
        }

        //Stats globales (personnelles + département)
        if ($hasEntityView) {
            $globalQuery = Task::query()->distinct()->where(function ($q) use ($employeeId, $departmentTreeIds) {
                $q->whereHas('assignees', fn($q) => $q->where('employee_id', $employeeId))
                    ->orWhereHas('assignees', fn($q) => $q->whereIn('department_id', $departmentTreeIds));
            });
        } else {
            $globalQuery = $personalQuery;
        }

        $global = $this->computeGlobalStats($globalQuery, $limit);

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

            // Tâches de ton département + fils s'il a la permission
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

    private function computeStats($query, int $limit): array
    {
        if (!$query) {
            return ['total' => 0, 'completed' => 0, 'pending' => 0, 'overdue' => 0, 'latest' => []];
        }

        // on compte les TÂCHES
        $baseQuery = (clone $query)->distinct();

        $total     = $baseQuery->count();
        $completed = (clone $baseQuery)->where('is_completed', true)->count();
        $pending   = $total - $completed;
        $overdue   = (clone $baseQuery)
            ->where('is_completed', false)
            ->whereNotNull('due_on')
            ->where('due_on', '<', now())
            ->count();

            $user = Auth()->user();
            $employee = $user->target()->withTrashed()->first();

            //assignées à l'utilisateur 
        $latest = (clone $baseQuery)
            ->join('employee_task', 'tasks.id', '=', 'employee_task.task_id')
            ->where('employee_task.employee_id', '=', $employee->id)
            ->select('tasks.uuid', 'tasks.name', 'tasks.status', 'tasks.due_on', 'tasks.is_completed', 'tasks.created_at')
            ->orderByDesc('tasks.created_at')
            ->limit($limit)
            ->get();


        return compact('total', 'completed', 'pending', 'overdue', 'latest');
    }

    private function computeGlobalStats($query, int $limit): array
    {
        $stats = $this->computeStats($query, $limit);
        return [
            'total_tasks'     => $stats['total'],
            'completed_tasks' => $stats['completed'],
            'pending_tasks'   => $stats['pending'],
            'overdue_tasks'   => $stats['overdue'],
            'latest_tasks'    => $stats['latest'],
        ];
    }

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
