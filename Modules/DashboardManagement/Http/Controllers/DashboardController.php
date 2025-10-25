<?php

namespace Modules\DashboardManagement\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\DashboardManagement\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboard_service) {}
   
    public function getDashboardStats()
    {
        $stats = $this->dashboard_service->getDashboardStats();

        return response()->json($stats);
    }

    public function getDashboardStatsTaskManagement()
    {
        $stats = $this->dashboard_service->getDashboardStatsTaskManagement();

        return response()->json($stats);
    }

    public function getDashboardStatsProjectManagement()
    {
        $stats = $this->dashboard_service->getDashboardStatsProjectManagement();

        return response()->json($stats);
    }

    public function getDashboardStatsMailManagement()
    {
        $stats = $this->dashboard_service->getDashboardStatsMailManagement();

        return response()->json($stats);
    }

    public function getDashboardStatsProductManagement()
    {
        $stats = $this->dashboard_service->getDashboardStatsProductManagement();

        return response()->json($stats);
    }
}
