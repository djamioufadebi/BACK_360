<?php

namespace Modules\DashboardManagement\Stats\Providers;

use Carbon\Carbon;
use App\Models\User;
use Modules\AdministrativeManagement\Entities\Announce;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProviderInterface;

class AnnounceStatsProvider implements DashboardStatsProviderInterface
{
    public function key(): string
    {
        return 'announces';
    }

    public function supports(User $user): bool
    {
        return true;
    }

    public function stats(User $user, array $options = []): array
    {
        $withItems  = $options['with_items'] ?? true;
        $limit      = (int)($options['limit'] ?? config('dashboard.default_limit', 5));
        $now        = Carbon::now();

        $totalPublic = Announce::query()
            ->where('visibility_scope', 'public')
            ->whereNotNull('publish_at')
            ->where('publish_at', '<=', $now)
            ->count();

        $data = [
            'counts' => [
                'total_public' => $totalPublic,
            ],
        ];

        if ($withItems) {
            $items = Announce::query()
                ->select(['uuid', 'title', 'content', 'slug', 'publish_at', 'expiration_date', 'created_at'])
                ->where('visibility_scope', 'public')
                ->whereNotNull('publish_at')
                ->where('publish_at', '<=', $now)
                ->orderByDesc('publish_at')
                ->limit($limit)
                ->get();

            $data['latest'] = $items;
        }

        return $data;
    }
}
