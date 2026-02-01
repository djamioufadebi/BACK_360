<?php

namespace Modules\ProductManagement\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ProductManagement\Services\ProductDashboardService;

class ProductDashboardController extends Controller
{
    public function __construct(protected ProductDashboardService $dashboard_service) {}

    /**
     * Obtenir les statistiques des articles et services
     * 
     * Ce point de terminaison permet d'obtenir les articles et services.
     *
     * @authenticated
     * 
     */
    public function getDashboardStats(Request $request)
    {
        $stats = $this->dashboard_service->getDashboardStats($request->user());

        return response()->json($stats);
    }
}
