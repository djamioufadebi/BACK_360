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

    public function getDashboardStatsTask(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsTask($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsProject(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsProject($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsMail(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsMail($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsProduct(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsProduct($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsClient(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsClient($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsAbsence(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsAbsence($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsFleet(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsFleet($request->user());

        return response()->json($stats);
    }

    public function getDashboardStatsInvoice(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStatsInvoice($request->user());

        return response()->json($stats);
    }
}
