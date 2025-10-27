<?php

namespace Modules\DashboardManagement\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\DashboardManagement\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboard_service) {}
   
    public function getDashboardStats(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStats($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsTaskManagement(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsTaskManagement($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsProjectManagement(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsProjectManagement($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsMailManagement(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsMailManagement($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsProductManagement(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsProductManagement($request->user());

        return response()->json($stats);
    }
}
