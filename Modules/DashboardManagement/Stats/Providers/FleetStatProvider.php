<?php

namespace Modules\DashboardManagement\Stats\Providers;

use App\Models\User;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProviderInterface;

class FleetStatProvider implements DashboardStatsProviderInterface
{
   
    public function key(): string
    {
        return 'fleet';
    }

    public function supports(User $user): bool
    {
        return (bool) $user;
    }

    public function stats(User $user, array $options = []): array
    {
        $limit = (int) config('dashboard.latest_limit', 5);

        $isAdmin = $user->hasAnyRole(['admin', 'president']);
        
        if ($isAdmin) {
            $base = Equipment::query();
        } else {
            $base = Equipment::query()
                ->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id);
                });
        }

        $total     = (clone $base)->count();
        $inmaintenance = (clone $base)->where('status', 'in_maintenance')->count();
        $available   = (clone $base)->where('status', 'available')->count();

        $notavailable   = (clone $base)->where('status', 'not_available')->count();
        $inuse   = (clone $base)->where('status', 'in_use')->count();
        $intransit   = (clone $base)->where('status', 'in_transit')->count();
        $reserved   = (clone $base)->where('status', 'reserved')->count();
        $outofservice   = (clone $base)->where('status', 'out_of_service')->count();
        $rented   = (clone $base)->where('status', 'rented')->count();
        $sold   = (clone $base)->where('status', 'sold')->count();
        $transferred   = (clone $base)->where('status', 'transferred')->count();
        $lost   = (clone $base)->where('status', 'lost')->count();
        $stolen   = (clone $base)->where('status', 'stolen')->count();
        $archived   = (clone $base)->where('status', 'archived')->count();
        $available   = (clone $base)->where('status', 'available')->count();
        $notavailable   = (clone $base)->where('status', 'not_available')->count();
        $inuse   = (clone $base)->where('status', 'in_use')->count();
        $intransit   = (clone $base)->where('status', 'in_transit')->count();
        $reserved   = (clone $base)->where('status', 'reserved')->count();
        $outofservice   = (clone $base)->where('status', 'out_of_service')->count();
        $rented   = (clone $base)->where('status', 'rented')->count();
        $sold   = (clone $base)->where('status', 'sold')->count();
        $transferred   = (clone $base)->where('status', 'transferred')->count();
        $lost   = (clone $base)->where('status', 'lost')->count();
        $stolen   = (clone $base)->where('status', 'stolen')->count();
        $archived   = (clone $base)->where('status', 'archived')->count();

        $latest = (clone $base)
            ->select(['uuid','name','status','created_at'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return [
            'total_equipment'     => $total,
            'in_maintenance_equipment' => $inmaintenance,
            'available_equipment'   => $available,
            'not_available_equipment'   => $notavailable,
            'inuse_equipment'   => $inuse,
            'intransit_equipment'   => $intransit,
            'reserved_equipment'   => $reserved,
            'outofservice_equipment'   => $outofservice,
            'rented_equipment'   => $rented,
            'sold_equipment'   => $sold,
            'transferred_equipment'   => $transferred,
            'lost_equipment'   => $lost,
            'stolen_equipment'   => $stolen,
            'archived_equipment'   => $archived,
            'latest_equipment'    => $latest,
        ];
    }
}
