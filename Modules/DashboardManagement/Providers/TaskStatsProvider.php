<?php

namespace Modules\DashboardManagement\Providers;

use App\Models\User;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProvider;

class TaskStatsProvider implements DashboardStatsProvider
{
    public function getStats(?User $user = null): array
    {
        if (!$user) {
            // Si pas d'utilisateur, renvoyer des stats vides ou publiques
            return [
                'latest_tasks' => [],
                'total_tasks' => 0,
                'completed_tasks' => 0,
                'pending_tasks' => 0,
                'overdue_tasks' => 0,
            ];
        }

        // Récupérer toutes les tâches liées à l'utilisateur
        // Supposons une relation user->tasks()
        $userTasks = $user->tasks();

        // Si vous utilisez un champ 'assigned_to_id' sur la table 'tasks'
        // $userTasks = Task::where('assigned_to_id', $user->id);

        $totalTasks = $userTasks->count();
        $completedTasks = (clone $userTasks)->where('status', 'completed')->count();
        $pendingTasks = (clone $userTasks)->where('status', 'pending')->count();
        $overdueTasks = (clone $userTasks)->where('status', 'pending')
            ->where('due_date', '<', now())->count();

        $latestTasks = (clone $userTasks)->latest('created_at')->limit(5)->get(['uuid', 'title', 'status', 'due_date']);

        return [
            'latest_tasks' => $latestTasks->toArray(),
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'pending_tasks' => $pendingTasks,
            'overdue_tasks' => $overdueTasks,
        ];
    }
}
