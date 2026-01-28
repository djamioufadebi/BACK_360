<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\TaskManagement\Http\Controllers\TaskController;
use Modules\TaskManagement\Http\Controllers\ReportController;
use Modules\TaskManagement\Http\Controllers\CommentController;
use Modules\TaskManagement\Http\Controllers\SectionController;
use Modules\TaskManagement\Http\Controllers\TaskStatsController;
use Modules\TaskManagement\Http\Controllers\TaskCommentController;
use Modules\TaskManagement\Http\Controllers\TaskPlanningController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1')->middleware('auth:api')->group(function () {

    //statistic task
    Route::get('task/stats', [TaskStatsController::class, 'getTasksStats']);

    //all tasks
    Route::get('all-tasks', [TaskController::class, 'getAllTasks']);

    //all plannings
    Route::get('all-plannings', [TaskPlanningController::class, 'getAllPlannings']);

    Route::apiResource('plannings', TaskPlanningController::class);

    Route::apiResource('plannings.sections', SectionController::class);

    Route::apiResource('sections.tasks', TaskController::class);

    Route::prefix('tasks')->group(function () {
        //complete task
        Route::put('{task}/complete', [TaskController::class, 'complete']);
        //assignees task
        Route::post('{task}/assignees', [TaskController::class, 'assignees']);
        //archive task
        Route::put('{task}/archive', [TaskController::class, 'archive']);
    });

    //recupérer les taches archivées
    Route::get('archived-tasks', [TaskController::class, 'getArchivedTasks']);

    //mes tâches qui me sont assignées
    Route::get('my-tasks', [TaskController::class, 'myTasks']);

    // Tâches assignées par plannings à l'utilisateur connecté[/INST]
    Route::get('my-assigned-by-plannings', [TaskController::class, 'myTasksAssignedByPlannings']);

    //voir plannings et tâches de mon département
    Route::get('my-department-plannings', [TaskController::class, 'myDepartmentPlannings']);

    // Nouvelle route pour les statistiques de tâches
    Route::get('tasks-stats', [TaskController::class, 'getTasksStats']);

    //endpoints pour enregsitrer tous ensemble : plannings, sections, tasks
    Route::post('/task-plannings/insert-all', [TaskController::class, 'insertAll']);
    //update all
    Route::post('/task-plannings/{planning}/update-all', [TaskController::class, 'updateAll']);

    Route::resource('tasks.comments', TaskCommentController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('reports/planning-tasks', [ReportController::class, 'generatePlanningReport']);

    //rapport ou details d'un planning
    Route::get('reports/planning-tasks/{planning}', [ReportController::class, 'planningReport']);

});
