<?php

namespace Modules\AbsenceManagement\Repositories\Eloquent;

use Illuminate\Support\Facades\Auth;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\AbsenceManagement\Entities\Absence;

class AbsenceStatRepository 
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

    public function getAbsenceStats($user): array
    {
        $limit = (int) config('dashboard.latest_limit', 5);

        $user = Auth::user();
        $employee = Auth::user()?->target;

        $departmentId = $employee?->department_id;
        $departementFilsIds = $this->getDepartmentTreeIds($departmentId);
        //recuperer tous les user_id des employés de ces departementsFilsIds
        $employeeIds = Employee::whereIn('department_id', $departementFilsIds)->pluck('id')->toArray();
        $canViewEntityPlannings = $user->hasPermissionTo('view_entity_absences');

        if ($canViewEntityPlannings) {
            $base = Absence::with(['employee', 'type'])
            ->whereIn('employee_id', $employeeIds);
        } else {
            $base = Absence::where('created_by', $user->id);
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
            ->select(['uuid', 'start_date', 'end_date', 'periods', 'business_days', 'reason', 'comment',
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