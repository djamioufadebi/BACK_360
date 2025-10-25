<?php

namespace Modules\AdministrativeManagement\Services;

use App\Models\User;
use Modules\AdministrativeManagement\Entities\Announce;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProvider;

class AnnouncementStatsProvider implements DashboardStatsProvider
{
    public function getStats(?User $user = null): array
    {
        $publicAnnounces = Announce::where('is_public', true)
            ->latest('published_at')
            ->limit(5)
            ->get(['uuid', 'title', 'published_at']);

        $totalAnnounces = Announce::where('is_public', true)->count();

        return [
            'latest_public_announces' => $publicAnnounces->toArray(),
            'total_public_announces' => $totalAnnounces,
        ];
    }
}
