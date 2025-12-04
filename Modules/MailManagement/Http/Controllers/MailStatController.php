<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\MailManagement\Services\MailStatService;

class MailStatController extends Controller
{
    
    public function __construct(protected MailStatService $mail_stat_service) {}

    public function getDashboardStats(Request $request)
    {
        $stats = $this->mail_stat_service->getDashboardStats($request->user());
        return response()->json($stats);
    }
}
