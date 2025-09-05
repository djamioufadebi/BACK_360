<?php

namespace Modules\HRManagement\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\HRManagement\Entities\Group;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Contracts\Support\Renderable;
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
use Modules\HRManagement\Services\DashboardStatisticsService;

class DashboardStatController extends Controller
{

    public function __construct(protected DashboardStatisticsService $service)
    {}

    public function dashboardStatistics(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'nullable|in:active,inactive,pending',
        ]);

        $stats = $this->service->getStatistics($validated);

        // Exemple d'extension dynamique : moyenne de messages par jour
        $this->service->addStatistic('average_messages_per_day', function ($startDate, $endDate) {
            $days = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
            return Message::whereBetween('created_at', [$startDate, $endDate])->count() / $days;
        });

        return response()->json(['data' => $stats], 200);
    }

    
}
