<?php

namespace Modules\HRManagement\Services;

use Carbon\Carbon;
use Modules\HRManagement\Entities\Group;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Entities\Visitor;
use Modules\VisitorManagement\Entities\AccessLog;
use Modules\VisitorManagement\Entities\AccessZone;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Entities\Message;
use Modules\AdministrativeManagement\Entities\Announce;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Entities\ServiceNote;

class DashboardStatisticsService 
{

    public function getStatistics(array $filters = [])
    {
        $startDate = $filters['start_date'] ?? Carbon::now()->subDays(30);
        $endDate = $filters['end_date'] ?? Carbon::now();
        $status = $filters['status'] ?? null;

        return [
            'total_visitors' => $this->getTotalVisitors($startDate, $endDate, $status),
            'active_zones' => $this->getActiveZones($startDate, $endDate, $status),
            'active_badges' => $this->getActiveBadges($startDate, $endDate, $status),
            'total_visits' => $this->getTotalVisits($startDate, $endDate, $status),
            'access_logs' => $this->getAccessLogs($startDate, $endDate, $status),
            'total_notes_de_service' => $this->getTotalNotesDeService($startDate, $endDate, $status),
            'total_groupes' => $this->getTotalGroupes($startDate, $endDate, $status),
            'total_employes' => $this->getTotalEmployes($startDate, $endDate, $status),
            'total_departements' => $this->getTotalDepartements($startDate, $endDate, $status),
            'total_evenements' => $this->getTotalEvenements($startDate, $endDate, $status),
            'total_annonces' => $this->getTotalAnnonces($startDate, $endDate, $status),
            'total_messages' => $this->getTotalMessages($startDate, $endDate, $status),
            'total_discussions' => $this->getTotalDiscussions($startDate, $endDate, $status),
        ];
    }

    private function getTotalVisitors($startDate, $endDate, $status)
    {
        return Visitor::whereBetween('created_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getActiveZones($startDate, $endDate, $status)
    {
        return AccessZone::where('is_active', true)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getActiveBadges($startDate, $endDate, $status)
    {
        return Badge::where('expires_at', '>', Carbon::now())
            ->whereBetween('issued_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getTotalVisits($startDate, $endDate, $status)
    {
        return Visit::whereBetween('check_in', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getAccessLogs($startDate, $endDate, $status)
    {
        return AccessLog::whereBetween('accessed_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getTotalNotesDeService($startDate, $endDate, $status)
    {
        return ServiceNote::whereBetween('created_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getTotalGroupes($startDate, $endDate, $status)
    {
        return Group::whereBetween('created_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getTotalEmployes($startDate, $endDate, $status)
    {
        return Employee::whereBetween('created_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getTotalDepartements($startDate, $endDate, $status)
    {
        return Department::whereBetween('created_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getTotalEvenements($startDate, $endDate, $status)
    {
        return Event::whereBetween('start_date', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getTotalAnnonces($startDate, $endDate, $status)
    {
        return Announce::whereBetween('created_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getTotalMessages($startDate, $endDate, $status)
    {
        return Message::whereBetween('created_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    private function getTotalDiscussions($startDate, $endDate, $status)
    {
        return Discussion::whereBetween('created_at', [$startDate, $endDate])
            ->when($status, fn($query) => $query->where('status', $status))
            ->count();
    }

    public function addStatistic(string $name, callable $callback)
    {
        $this->{$name} = $callback;
    }
}