<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\VisitorManagement\Http\Controllers\BadgeController;
use Modules\VisitorManagement\Http\Controllers\VisitController;
use Modules\VisitorManagement\Http\Controllers\VisitorController;
use Modules\VisitorManagement\Http\Controllers\AccessLogController;
use Modules\VisitorManagement\Http\Controllers\AccessZoneController;
use Modules\VisitorManagement\Http\Controllers\VisitorManagementController;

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

    ///visits/stats
    Route::get('/visits/stats', [VisitorManagementController::class, 'stats']);

    Route::post('visitors/multiple', [VisitorController::class, 'storeMultiple']);


    Route::apiResource('visitors', VisitorController::class);

    Route::apiResource('visits', VisitController::class);
    
    Route::apiResource('badges', BadgeController::class);
    
    Route::apiResource('access_zones', AccessZoneController::class);

    Route::apiResource('access_logs', AccessLogController::class);

    
    Route::prefix('visits/visit')->group(function () {
        //route pour check-in
        Route::post('/check-in', [AccessLogController::class, 'checkIn']);
        //route pour check-out
        Route::post('/check-out', [AccessLogController::class, 'checkOut']);
        //route pour issue-badge
        Route::post('/issue-badge', [VisitController::class, 'issueBadge']);
        //route pour log-access
        Route::post('/log-access', [VisitController::class, 'logAccess']);

        //route pour exporter les visites
        Route::get('/export', [VisitController::class, 'export']);
    });

    Route::prefix('access_zones/access_zone')->group(function () {

        Route::post('/check-in', [AccessLogController::class, 'checkIn']);
        Route::post('/check-out', [AccessLogController::class, 'checkOut']);
        //route pour disable
        Route::put('/disable', [AccessZoneController::class, 'disable']);
        //route pour report
        Route::get('/report', [AccessZoneController::class, 'report']);
    });


});