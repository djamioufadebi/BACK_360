<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\AbsenceManagement\Http\Controllers\AbsenceController;
use Modules\AbsenceManagement\Http\Controllers\AbsenceStatController;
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

    //Obtenir les stats des absences en fonction de l'utilisateur connecté
    Route::get('absences/stats', [AbsenceStatController::class, 'getAbsenceStats']);
     // Types
    Route::apiResource('types', AbsenceTypeController::class);
    Route::put('types/{type}/activate',       [AbsenceTypeController::class,'activate']);
    // Mes demandes d’absence
    Route::get('absences/my-requests',   [AbsenceController::class,'myRequests']);
    // Mes absences (validées et en cours)
    Route::get('absences/my-absences',   [AbsenceController::class,'myAbsences']);
    //Les absences de mon équipe/ departements
    Route::get('absences/team-absences', [AbsenceController::class,'teamAbsences']);

    Route::post('absences/calculate-dates', [AbsenceController::class, 'calculateDates']);

    //endpoints pour recupérer les absences des employés pour le calendrier
    Route::get('absences/calendar', [AbsenceController::class, 'calendar']);

    Route::apiResource('absences', AbsenceController::class);

    // Actions
    //rendre actif / inactif une absence
    Route::put('absences/{absence}/activate',             [AbsenceController::class,'activate']);
    Route::put('absences/{absence}/submit',         [AbsenceController::class,'submit']);
    Route::post('absences/{absence}/cancel',        [AbsenceController::class,'cancel']);
    Route::post('absences/{absence}/approve-manager',[AbsenceController::class,'approveManager']);
    Route::post('absences/{absence}/approve-hr',    [AbsenceController::class,'approveHr']);
    Route::post('absences/{absence}/reject',        [AbsenceController::class,'reject']);
    Route::put('types/{type}/activate',             [AbsenceTypeController::class,'activate']);

    
});