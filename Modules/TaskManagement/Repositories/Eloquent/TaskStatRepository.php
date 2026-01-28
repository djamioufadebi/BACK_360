<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\TaskManagement\Entities\Task;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;

class TaskStatRepository
{

    public function getTasksStats($user, array $options = []): array
    {
        $limit = (int) ($options['limit'] ?? config('dashboard.latest_limit', 10));

        // Récupération de l'employé lié à l'utilisateur
        $employee = $user->target()->withTrashed()->first();
        if (!$employee) {
            return $this->zeroStats($limit);
        }

        $employeeId = $employee->id;
        $departmentId = $employee->department_id;

        // Récupération de tous les départements fils
        $departmentIds = $this->getDepartmentTreeIds($departmentId);

        // Récupération de tous les employés de ces départements
        $employeeIds = Employee::whereIn('department_id', $departmentIds)->pluck('id')->toArray();

        //les user_ids de ces employees
        $userIds = User::whereIn('target_id', $employeeIds)->pluck('id')->toArray();

        // Permission : voir tout l'entité ?
        $canViewEntity = $user->hasPermissionTo('view_entity_plannings');

       // Stats des tâches personnelles
        $personalTasks = Task::query()->where('is_archived', false)
            ->whereHas('assignees', function ($q) use ($employeeId) {
                $q->where('employee_id', $employeeId);
            });

        $personalStats = $this->simpleStats($personalTasks, $limit);


        // Stats des tâches du département (si permission est disponible)
        if ($canViewEntity) {

            // Tâches de tous les employés du département
            $departmentTasks = Task::query()->with(['section.planning'])->where('is_archived', false)
                ->whereHas('assignees', function ($q) use ($employeeIds) {
                    $q->whereIn('employee_id', $employeeIds);
                })
                // Filtre sur les tâches créées par les employés du département et des départements fils
                ->whereHas('section.planning', function ($q) use ($userIds) {
                    $q->whereIn('created_by', $userIds);
                });

            $departmentStats = $this->simpleStats($departmentTasks, $limit);

            // Stats globales = tâches perso + tâches département
            $globalTasks = Task::query()->where('is_archived', false)
                ->where(function ($q) use ($employeeId, $employeeIds) {
                    $q->whereHas('assignees', function ($q2) use ($employeeId) {
                        $q2->where('employee_id', $employeeId);
                    })
                        ->orWhereHas('assignees', function ($q3) use ($employeeIds) {
                            $q3->whereIn('employee_id', $employeeIds);
                        });
                });

            $globalStats = $this->simpleStats($globalTasks, $limit);
        } else {

            // Pas de permission → stats départementales = 0
            $departmentStats = $this->zeroStats($limit);

            // Global = seulement les tâches perso
            $globalStats = $this->simpleStats($personalTasks, $limit);
        }

        return [
            'view_entity' => $canViewEntity,

            'my_tasks' => $personalStats,

            'department_tasks' => $canViewEntity ? $departmentStats : null,

            'global' => $globalStats,
        ];
    }

    private function simpleStats($query, int $limit): array
    {
        // Total
        $total = $query->count();

        // Terminées
        $completed = (clone $query)
            ->where('is_completed', true)
            ->count();

        // En attente (date d’échéance future)
        $pending = (clone $query)
            ->where('status', 'pending')
            ->where('due_on', '>=', today())
            ->count();

        // En retard
        $overdue = (clone $query)
            ->where('is_completed', false)
            ->where('due_on', '<', today())
            ->count();

        //Archiver
        // $archived_tasks = (clone $query)
        //     ->where('is_archived', true)
        //     ->count();

        // Dernières tâches
        $latest = (clone $query)
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get(['uuid', 'name', 'status', 'start_on', 'due_on', 'is_completed', 'created_at']);

        return compact('total', 'completed', 'pending', 'overdue', 'latest');
    }

    private function zeroStats(int $limit): array
    {
        return [
            'total'     => 0,
            'completed' => 0,
            'pending'   => 0,
            'overdue'   => 0,
            'archived_tasks' => 0,
            // 'pending_overdue' => 0,
            // 'completed_overdue' => 0,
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
