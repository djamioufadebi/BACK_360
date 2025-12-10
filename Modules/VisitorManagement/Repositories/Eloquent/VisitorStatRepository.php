<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Entities\Visitor;
use Modules\VisitorManagement\Enums\BadgeStatus;
use Modules\VisitorManagement\Enums\VisitStatus;
use Modules\VisitorManagement\Entities\AccessZone;

class VisitorStatRepository
{
    private function getDepartmentTreeIds(int $departmentId): array
    {
        $ids = [$departmentId];
        $children = Department::where('parent_id', $departmentId)->pluck('id')->toArray();
        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getDepartmentTreeIds($childId));
        }

        return array_unique($ids);
    }

    public function getVisitorStats(Request $request)
    {
        $limit = (int) config('dashboard.latest_limit', 10);

        $user = Auth::user();
        $employee = null;
        $employeeIds = [];

        if ($user->target_type === Employee::class) {
            $employee = $user->target()->withTrashed()->first(['id', 'department_id']);
        }

        if ($employee?->department_id) {
            $departmentIds = $this->getDepartmentTreeIds($employee->department_id);
            $employeeIds = Employee::whereIn('department_id', $departmentIds)
                ->pluck('id')
                ->toArray();
        }
        $canViewEntityVisits = $user->hasPermissionTo('view_entity_visits');
        $canViewAllVisits = $user->hasPermissionTo('view_all_visits');

        // Construction de la query des visites visibles
        $visitsQuery = Visit::query();

        if ($canViewAllVisits) {
            $visitsQuery = $visitsQuery;
        } elseif ($canViewEntityVisits) {
            $visitsQuery->where('employee_visited_id', $employeeIds);
        } else {
            $visitsQuery->where('created_by', $user->id);
        }

        // Stats rapides
        $totalVisits = $visitsQuery->count();
        $scheduledVisitsCount = $visitsQuery->where('status', VisitStatus::scheduled)->count();
        $checkedInVisitsCount = $visitsQuery->where('status', VisitStatus::checked_in)->count();
        $checkedOutVisitsCount = $visitsQuery->where('status', VisitStatus::checked_out)->count();
        $cancelledVisitsCount = $visitsQuery->where('status', VisitStatus::cancelled)->count();

        // il faut récupérer quelques champs de la table visit pas besoin de toutes les colonnes et toutes les relations
        $latestVisits = (clone $visitsQuery)
            ->select('id', 'uuid', 'purpose', 'status', 'checkin_time', 'checkout_time', 'created_at')
            ->with([
                'visitors:uuid,full_name,email,phone',
                'employeeVisited:uuid,first_name,last_name',
                'badge:id,badge_code, expired_at, status',
            ])
            ->latest('checkin_time')
            ->take($limit)
            ->get();

        return [
            'visits' =>[
                'total' => $totalVisits,
                 VisitStatus::getLabel(VisitStatus::scheduled) => $scheduledVisitsCount,
                 VisitStatus::getLabel(VisitStatus::checked_in) => $checkedInVisitsCount,
                VisitStatus::getLabel(VisitStatus::checked_out) => $checkedOutVisitsCount,
                VisitStatus::getLabel(VisitStatus::cancelled) => $cancelledVisitsCount,
            ],
            'latest' => $latestVisits,
            'badges' => $this->getBadgeStats(),
            'visitors' => $this->getVisitorCount(),
            'zones' => $this->getZoneCount(),
        ];
    }

    //stats badges
    public function getBadgeStats(): array
    {
        // compter le nombre de badges par status
        $badges = Badge::all();
        $totalBadges = $badges->count();
        $inactiveBadges = $badges->where('status', BadgeStatus::INACTIVE)->count();
        $activeBadges = $badges->where('status', BadgeStatus::ACTIVE)->count();
        $expiredBadges = $badges->where('status', BadgeStatus::EXPIRED)->count();
        $lostBadges = $badges->where('status', BadgeStatus::LOST)->count();
        $damagedBadges = $badges->where('status', BadgeStatus::DAMAGED)->count();

        return [
            'total' => $totalBadges,
            BadgeStatus::getLabel(BadgeStatus::ACTIVE) => $activeBadges,
            BadgeStatus::getLabel(BadgeStatus::INACTIVE) => $inactiveBadges,
            BadgeStatus::getLabel(BadgeStatus::EXPIRED) => $expiredBadges,
            BadgeStatus::getLabel(BadgeStatus::LOST) => $lostBadges,
            BadgeStatus::getLabel(BadgeStatus::DAMAGED) => $damagedBadges,
        ];

    }

    // stats des visitors
    public function getVisitorCount() : array
    {
        // count le nombre de visitors par status
        $visitors = Visitor::all();
        $totalVisitors = $visitors->count();
        $activeVisitors = $visitors->where('is_active', true)->count();
        $inactiveVisitors = $visitors->where('is_active', false)->count();

        return [
            'total' => $totalVisitors,
            'active' => $activeVisitors,
            'inactive' => $inactiveVisitors,
        ];
    }

    // stats des zones
    public function getZoneCount() : array
    {
        // count le nombre de zones par status et "is_active"
        $zones = AccessZone::all();
        $totalZones = $zones->count();
        $activeZones = $zones->where('is_active', true)->count();
        $inactiveZones = $zones->where('is_active', false)->count();

        return [
            'total' => $totalZones,
            'active' => $activeZones,
            'inactive' => $inactiveZones,
        ];
    }
}
