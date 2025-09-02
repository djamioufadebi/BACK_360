<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\VisitorManagement\Http\Controllers\VisitController;
use Modules\VisitorManagement\Http\Controllers\VisitorController;
use Modules\VisitorManagement\Http\Controllers\AccessLogController;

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

    Route::apiResource('access-logs', AccessLogController::class);

    Route::prefix('visits')->group(function () {
        Route::put('{visit}/disable', [VisitController::class, 'disable']);
        Route::put('{visit}/mark-as-read', [VisitController::class, 'markAsRead']);

    });

});