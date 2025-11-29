<?php

namespace Modules\DashboardManagement\Providers;

use App\Models\User;
use Modules\TaskManagement\Entities\Task;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProviderInterface;

class TaskStatsProvider implements DashboardStatsProviderInterface
{
    public function key(): string
    {
        return 'tasks';
    }

    public function supports(User $user): bool
    {
        return (bool) $user;
    }

    public function stats(User $user, array $options = []): array
    {
        $limit = (int) config('dashboard.latest_limit', 5);

    //L'administrateur quand le role est admin ou president voit toutes les tâches  peut importe le statut, sinon il voit uniquement ses propres courriers

    $isAdmin = $user->hasAnyRole(['admin', 'president']);

      if ($isAdmin) {
        $base = Task::query();
      } else {
        $base = Task::query()
            ->where(function ($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhereHas('assignees', fn($a) => $a->where('users.id', $user->id));
            });
      }

        $total     = (clone $base)->count();
        $completed = (clone $base)->where('status', 'completed')->count();
        $pending   = (clone $base)->whereIn('status', ['assigned','in_progress','pending'])->count();
        $overdue   = (clone $base)->whereIn('status', ['assigned','in_progress','pending'])
                                  ->whereNotNull('due_date')
                                  ->where('due_date', '<', now())
                                  ->count();

        $latest = (clone $base)
            ->select(['uuid','name','status','due_date','created_at'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return [
            'total_tasks'     => $total,
            'completed_tasks' => $completed,
            'pending_tasks'   => $pending,
            'overdue_tasks'   => $overdue,
            'latest_tasks'    => $latest,
        ];
    }
}
