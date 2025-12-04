<?php

namespace Modules\DashboardManagement\Stats\Providers;

use App\Models\User;
use Modules\ClientManagement\Entities\Client;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProviderInterface;

class ClientManagementStatProvider implements DashboardStatsProviderInterface
{
    
    public function key(): string
    {
        return 'clients';
    }

    public function supports(User $user): bool
    {
        return (bool) $user;
    }

    public function stats(User $user, array $options = []): array
    {
        $limit = (int) config('dashboard.latest_limit', 5);

        $base = Client::query()
            ->where(function ($q) use ($user) {
                $q->where('created_by', $user->id);
            });

        $total     = (clone $base)->count();
        $draft     = (clone $base)->where('status', 'draft')->count();

        $latest = (clone $base)
            ->select(['uuid', 'name', 'email', 'phone', 'address', 'status', 'created_at'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return [
            'total_clients'     => $total,
            'draft_clients' => $draft,
            'latest_clients'    => $latest,
        ];
    }
}
