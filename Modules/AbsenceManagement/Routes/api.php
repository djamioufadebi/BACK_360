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
    Route::get('absences/my',   [AbsenceController::class,'my']);
    Route::get('absences/team', [AbsenceController::class,'team']);

    Route::post('absences/calculate-dates', [AbsenceController::class, 'calculateDates']);

    //endpoints pour recupérer les absences des employés pour le calendrier
    Route::get('absences/calendar', [AbsenceController::class, 'calendar']);

    Route::apiResource('absences', AbsenceController::class);

    // Actions
    Route::put('absences/{absence}/submit',         [AbsenceController::class,'submit']);
    Route::post('absences/{absence}/cancel',         [AbsenceController::class,'cancel']);
    Route::post('absences/{absence}/approve-manager',[AbsenceController::class,'approveManager']);
    Route::post('absences/{absence}/approve-hr',     [AbsenceController::class,'approveHr']);
    Route::post('absences/{absence}/reject',         [AbsenceController::class,'reject']);
});