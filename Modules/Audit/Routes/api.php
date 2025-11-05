<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Audit\Http\Controllers\ActivityLogController;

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

Route::middleware(['auth:api'])
    ->prefix('v1/admin/audit')
    ->group(function () {
        Route::get('logs',        [ActivityLogController::class, 'index']);   // liste + filtres
        Route::get('logs/stats',  [ActivityLogController::class, 'stats']);   // stats (event/log_name/time)
        Route::get('logs/{id}',   [ActivityLogController::class, 'show']);    // détail
    });
