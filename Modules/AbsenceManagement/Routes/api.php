<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\AbsenceManagement\Http\Controllers\AbsenceController;
use Modules\AbsenceManagement\Http\Controllers\AbsenceTypeController;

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
     // Types
    Route::apiResource('types', AbsenceTypeController::class);

    // Demandes
    Route::get('requests/my',   [AbsenceController::class,'my']);
    Route::get('requests/team', [AbsenceController::class,'team']);

    Route::apiResource('requests', AbsenceController::class);

    // Actions
    Route::post('requests/{absence}/cancel',         [AbsenceController::class,'cancel']);
    Route::post('requests/{absence}/approve-manager',[AbsenceController::class,'approveManager']);
    Route::post('requests/{absence}/approve-hr',     [AbsenceController::class,'approveHr']);
    Route::post('requests/{absence}/reject',         [AbsenceController::class,'reject']);
});