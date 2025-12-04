<?php

namespace Modules\DashboardManagement\Stats\Providers;

use App\Models\User;
use Modules\AbsenceManagement\Entities\Absence;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProviderInterface;

class AbsenceStatProvider implements DashboardStatsProviderInterface
{
    public function key(): string
    {
        return 'absences';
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
            $base = Absence::query();
        } else {
            $base = Absence::query()
                ->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id);
                });
        }

        /**draft,  pending, submitted, approved_manager, approved_hr, rejected, canceled*/
        $total     = (clone $base)->count();
        $draft     = (clone $base)->where('status', 'draft')->count();
        $pending   = (clone $base)->whereIn('status', ['pending', 'in_progress', 'submitted'])->count();
        $submitted = (clone $base)->where('status', 'submitted')->count();
        $approved_manager = (clone $base)->where('status', 'approved_manager')->count();
        $approved_hr = (clone $base)->where('status', 'approved_hr')->count();
        $rejected   = (clone $base)->where('status', 'rejected')->count();
        $canceled   = (clone $base)->where('status', 'canceled')->count();
        $overdue   = (clone $base)->whereIn('status', ['pending', 'in_progress', 'submitted'])
        //start_date, end_date, return_date - overdue absences
        ->where(function ($q) {
            $q->where('start_date', '<', now())
                ->orWhere('end_date', '>', now());
        })
        ->orWhere(function ($q) {
            $q->whereNotNull('return_date')
                ->where('return_date', '<', now());
        })
        ->count();

        $latest = (clone $base)
            ->select(['uuid', 'employee_id', 'absence_type_id', 'start_date', 'end_date', 'periods', 'business_days', 'reason', 'comment',
                     'contact_phone', 'destination', 'address_during_absence', 'status', 'created_at'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return [
            'total_absences'     => $total,
            'draft_absences' => $draft,
            'pending_absences'   => $pending,
            'submitted_absences'   => $submitted,
            'approved_manager_absences'   => $approved_manager,
            'approved_hr_absences'   => $approved_hr,
            'rejected_absences'   => $rejected,
            'canceled_absences'   => $canceled,
            'overdue_absences'   => $overdue,
            'latest_absences'    => $latest,
        ];
    }
}
