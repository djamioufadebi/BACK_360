<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\MailManagement\Http\Controllers\ContactController;
use Modules\MailManagement\Http\Controllers\MailItemController;
use Modules\MailManagement\Http\Controllers\MailAssignmentController;
use Modules\MailManagement\Http\Controllers\MailHistoryLogController;
use Modules\MailManagement\Http\Controllers\MailProcessingController;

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

    Route::apiResource('contacts', ContactController::class);

    Route::apiResource('mail-items', MailItemController::class);

    Route::apiResource('mail-items.assignments', MailAssignmentController::class);
    Route::get('mail-items/assignments/all', [MailAssignmentController::class, 'getAllMailAssignments']);

    //Routes pour les actions sur les affectations
    Route::prefix('mail-assignments/{assignment}')->group(function () {
        Route::put('start-processing', [MailProcessingController::class, 'startProcessing']);
        Route::put('complete-processing', [MailProcessingController::class, 'completeProcessing']);
        // Route::post('comments', [MailProcessingController::class, 'addComment']);
        //Pour les traitements
        Route::post('treatments', [MailProcessingController::class, 'storeTreatment']);
    });

    //Routes pour les actions sur les courriers
    Route::prefix('mail-items')->group(function () {
        //ROute de soumission
        Route::put('{mail-item}/submit', [MailItemController::class, 'submit']);
        Route::put('{mail-item}/disable', [MailItemController::class, 'disable']);
        Route::put('{mail-item}/mark-as-read', [MailItemController::class, 'markAsRead']);
    });

    //Routes pour les actions sur les historiques
    Route::prefix('mail-items')->group(function () {
        Route::apiResource('{mail-item}/history-logs', MailHistoryLogController::class);
    });

});
