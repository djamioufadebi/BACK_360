<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\VisitorManagement\Http\Controllers\BadgeController;
use Modules\VisitorManagement\Http\Controllers\VisitController;
use Modules\VisitorManagement\Http\Controllers\VisitorController;
use Modules\VisitorManagement\Http\Controllers\AccessLogController;
use Modules\VisitorManagement\Http\Controllers\AccessZoneController;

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

    Route::apiResource('visitors', VisitorController::class);

    Route::apiResource('visits', VisitController::class);
    
    Route::apiResource('badges', BadgeController::class);

    Route::apiResource('access_logs', AccessLogController::class);

    Route::prefix('visits')->group(function () {
        Route::put('{visit}/disable', [VisitController::class, 'disable']);
        Route::put('{visit}/mark-as-read', [VisitController::class, 'markAsRead']);
    });

    // Actions spécifiques sur une visite (le "coeur" du module)
    Route::post('visits/{visit}/check-in', [VisitController::class, 'checkIn']);
    Route::post('visits/{visit}/check-out', [VisitController::class, 'checkOut']);

    Route::apiResource('access_zones', AccessZoneController::class);

    Route::prefix('access_zones')->group(function () {
        Route::put('{access_zone}/disable', [AccessZoneController::class, 'disable'])->name('access_zones.disable');
    });

    Route::post('visits/{visit}/issue-badge', [VisitController::class, 'issueBadge']);
    Route::post('visits/{visit}/log-access', [VisitController::class, 'logAccess']);

});