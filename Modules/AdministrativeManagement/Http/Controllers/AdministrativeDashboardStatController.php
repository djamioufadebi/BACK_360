<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\AdministrativeManagement\Services\AdministrativeDashboardStatService;

class AdministrativeDashboardStatController extends Controller
{

    public function __construct(
        private AdministrativeDashboardStatService $administrative_dashboard_stat_service
    ) {}

    /**
     * @group -Statistique Administrative : announces, event, service notes
     *
     * Obtenir les statistiques du tableau de bord
     */
    public function getDashboardStats(Request $request){

       $stats = $this->administrative_dashboard_stat_service->getDashboardStats($request->user());

        return response()->json($stats);
    }
}
