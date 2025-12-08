<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Entities\Visitor;
use Modules\VisitorManagement\Entities\AccessZone;

class VisitorStatRepository 
{

    private function getCurrentUserDepartmentTreeIds(): array
    {
        $user = Auth::user();
        $employee = $user->target;
        if (!$employee?->department_id) {
            return [];
        }
        return $this->getDepartmentTreeIds($employee->department_id);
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

    public function getVisitorStats(Request $request)
    {
         $limit = (int) config('dashboard.latest_limit', 10);

        $user = Auth::user();
        $employee = $user->target;

        $departmentId = $employee?->department_id;
        $departementFilsIds = $this->getDepartmentTreeIds($departmentId);
        //recuperer tous les user_id des employés de ces departementsFilsIds
        $employeeIds = Employee::whereIn('department_id', $departementFilsIds)->pluck('id')->toArray();
        $canViewEntityVisits = $user->hasPermissionTo('view_entity_visits');
        $canViewAllVisits = $user->hasPermissionTo('view_all_visits');

        if  ($canViewAllVisits) {
            $visits = Visit::with('visitors', 'employeeVisited', 'badge', 'creator', 'editor');
        } 
        elseif ($canViewEntityVisits) {
            $visits = Visit::with('visitors', 'employeeVisited', 'badge', 'creator', 'editor')->whereIn('employee_visited_id', $employeeIds);
        }
        else {
            $visits = Visit::with('visitors', 'badge', 'creator', 'editor')->where('created_by', $user->id);
        }

        //il faut récupérer quelques champs de la table visit pas besoin de toutes les colonnes et toutes les relations " 'purpose', 'notes',
        //'checkin_time', 'checkout_time', 'status',"
        $latestVisits = $visits->latest()->take($limit)->select('purpose', 'notes', 'checkin_time', 'checkout_time', 'status')->get();

        return [
            'visits_count' => $visits->count(),
            'latest' => $latestVisits,
            'badges_count' => $this->getBadgeStats(),
            'visitors_count' => $this->getVisitorCount(),
            'zones_count' => $this->getZoneCount(),
        ];
    }

    public function getBadgeStats()
    {
        //compter le nombre de badges par status
        $badges = Badge::groupBy('status')->count();
        return $badges;
    }

    //le nombre de visitors par status
    public function getVisitorCount()
    {
        //count le nombre de visitors par status
        $visitors = Visitor::groupBy('status')->count();
        return $visitors;
    }

    //le nombre de zones par status
    public function getZoneCount()
    {
        //count le nombre de zones par status et "is_active"
        $zones = AccessZone::groupBy('status')->count();
        return $zones;
    }
}