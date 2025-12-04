<?php

namespace Modules\DashboardManagement\Stats\Providers;

use App\Models\User;
use Modules\TaskManagement\Entities\Task;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProviderInterface;

class TaskStatsProvider implements DashboardStatsProviderInterface
{
    public function key(): string
    {
        return 'tasks';
    }

    public function supports(User $user): bool
    {
            return true;
    }


    public function stats(User $user, array $options = []): array
    {
        $limit = (int) config('dashboard.latest_limit', 5);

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
            $departmentQuery = null;
        }

        // Stats personnelles
        $personal = $this->computeStats($personalQuery, $limit);

        // Stats départementales (seulement si permission
        if ($hasEntityView) {
            $department = $this->computeStats($departmentQuery, $limit);
        } else {
            $department = null;
        }

        //Stats globales (personnelles + département si applicable)
        if ($hasEntityView) {
            $globalQuery = Task::query()->where(function ($q) use ($employeeId, $departmentTreeIds) {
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

            // Vue globale (utilisée pour les graphiques généraux)
            'global' => $global,
        ];
    }

    private function computeStats($query, int $limit): array
    {
        if (!$query) {
            return ['total' => 0, 'completed' => 0, 'pending' => 0, 'overdue' => 0, 'latest' => []];
        }

        $total     = (clone $query)->count();
        $completed = (clone $query)->where('is_completed', true)->count();
        $pending   = $total - $completed;
        $overdue   = (clone $query)
            ->where('is_completed', false)
            ->whereNotNull('due_on')
            ->where('due_on', '<', now())
            ->count();

        $latest = (clone $query)
            ->select('uuid', 'name', 'status', 'due_on', 'is_completed', 'created_at')
            ->orderByDesc('created_at')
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
            'department_tasks' => null,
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
