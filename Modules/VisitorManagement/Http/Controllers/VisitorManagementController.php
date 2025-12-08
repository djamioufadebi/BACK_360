<?php

namespace Modules\VisitorManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\VisitorManagement\Services\VisitorStatService;

class VisitorManagementController extends Controller
{
    public function __construct(protected VisitorStatService $visitor_stat_service) {}
    
    /**
     * @group Visitor Management
     * Stats des visites
     *
     * @authenticated
     * @response 200 { "success": true, "message": "Stats des visites", "data": {...} }
     */
    public function stats(Request $request) 
    {
        $stats = $this->visitor_stat_service->getVisitorStats($request);
        return response()->json($stats);
    }

    /**
     * @group Visitor Management
     * Latest des visites
     *
     * @authenticated
     * @response 200 { "success": true, "message": "Stats des visites", "data": {...} }
     */
    public function latest(Request $request)
    {
        $stats = $this->visitor_stat_service->getVisitorStats($request);
        return response()->json($stats);
    }
}
