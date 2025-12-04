<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\DashboardManagement\Http\Controllers\DashboardController;


Route::prefix('v1')->middleware('auth:api')->group(function () {
  
    Route::get('general/dashboard-stats', [DashboardController::class, 'getDashboardStats']);

    // //Pour chaque module 
    // //module TaskManagement
    // Route::get('task/dashboard-stats', [DashboardController::class, 'getDashboardStatsTask']);

    // //module ProjectManagement
    // Route::get('project/dashboard-stats', [DashboardController::class, 'getDashboardStatsProject']);

    // //Module MailManagement
    // Route::get('mail/dashboard-stats', [DashboardController::class, 'getDashboardStatsMail']);
 
    // //module ProductManagement
    // Route::get('product/dashboard-stats', [DashboardController::class, 'getDashboardStatsProduct']);

    // //module ClientManagement
    // Route::get('client/dashboard-stats', [DashboardController::class, 'getDashboardStatsClient']);

    // //module FleetAndAssetManagement
    // Route::get('fleet/dashboard-stats', [DashboardController::class, 'getDashboardStatsFleet']);

    // //module AbsenceManagement
    // Route::get('absence/dashboard-stats', [DashboardController::class, 'getDashboardStatsAbsence']);

    // //module InvoicingManagement
    // Route::get('invoice/dashboard-stats', [DashboardController::class, 'getDashboardStatsInvoice']);
 
});