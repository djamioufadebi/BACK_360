<?php

namespace Modules\TaskManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\TaskManagement\Services\TaskStatsService;

class TaskStatsController extends Controller
{
  
    public function __construct(
        private TaskStatsService $task_stat_service
    ) {}

    
    /**
     * @group -Statistique des Tâches
     *
     * Obtenir les statistiques des tâches
     */
    public function getTasksStats(Request $request){

       $stats = $this->task_stat_service->getTasksStats($request->user());

        return response()->json($stats);
    }
}
