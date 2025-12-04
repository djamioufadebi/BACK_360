<?php

namespace Modules\AbsenceManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\AbsenceManagement\Services\AbsenceStatService;

class AbsenceStatController extends Controller
{
   
    //getAbsenceStats
     public function __construct(
        private AbsenceStatService $absence_stat_service
    ) {}

    
    /**
     * @group -Statistique des Absences
     *
     * Obtenir les statistiques des absences
     */
    public function getAbsenceStats(Request $request){

       $stats = $this->absence_stat_service->getAbsenceStats($request->user());

        return response()->json($stats);
    }
}
