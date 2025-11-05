<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\DashboardManagement\Http\Controllers\DashboardController;


Route::prefix('v1')->middleware('auth:api')->group(function () {
  
    Route::get('general/dashboard-stats', [DashboardController::class, 'getDashboardStats']);

    //Pour chaque module 
    //module TaskManagement
    Route::get('task/dashboard-stats', [DashboardController::class, 'getDashboardStatsTaskManagement']);

    //module ProjectManagement
    Route::get('project/dashboard-stats', [DashboardController::class, 'getDashboardStatsProjectManagement']);

    //Module MailManagement
    Route::get('mail/dashboard-stats', [DashboardController::class, 'getDashboardStatsMailManagement']);
 
    //module ProductManagement
    Route::get('product/dashboard-stats', [DashboardController::class, 'getDashboardStatsProductManagement']);
 
});