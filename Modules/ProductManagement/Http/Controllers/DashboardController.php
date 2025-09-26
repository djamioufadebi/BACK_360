<?php

namespace Modules\ProductManagement\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\ProductManagement\Services\DashboardService;

/**
 * @group Dashboard Produits - Admin
 *
 * Ces points de terminaisons permettent d'avoir les statistiques des produits du côté des administrateurs.
 */
class DashboardController extends Controller
{

    public function __construct(protected DashboardService $dashboard_service) {}

    /**
     * Obtenir les statistiques des articles et services
     * 
     * Ce point de terminaison permet d'obtenir les articles et services.
     *
     * @authenticated
     * 
     */
    public function getDashboardStats()
    {
        $stats = $this->dashboard_service->getDashboardStats();

        return response()->json($stats);
    }
}
