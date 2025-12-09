<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\HRManagement\Entities\Department;
use Modules\HRManagement\Entities\Employee;
use Modules\VisitorManagement\Entities\AccessZone;
use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Entities\Visitor;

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

        // === 1. Construction de la query des visites visibles ===
        $visitsQuery = Visit::query();

        if ($canViewAllVisits) {
            $visitsQuery = Visit::query();
        } elseif ($canViewEntityVisits) {
            $visitsQuery->where('employee_visited_id', $employeeIds);
        } else {
            $visitsQuery = Visit::where('created_by', $user->id);
        }

        // === 2. Stats rapides ===
        $totalVisits = $visitsQuery->count();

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
            'visits_count' => $totalVisits,
            'latest' => $latestVisits,
            'badges_count' => $this->getBadgeStats(),
            'visitors_count' => $this->getVisitorCount(),
            'zones_count' => $this->getZoneCount(),
        ];
    }

    public function getBadgeStats()
    {
        // compter le nombre de badges par status
        $badges = Badge::groupBy('status')->count();

        return $badges;
    }

    // le nombre de visitors par status
    public function getVisitorCount()
    {
        // count le nombre de visitors par status
        $visitors = Visitor::groupBy('status')->count();

        return $visitors;
    }

    // le nombre de zones par status
    public function getZoneCount()
    {
        // count le nombre de zones par status et "is_active"
        $zones = AccessZone::groupBy('status')->count();

        return $zones;
    }
}
