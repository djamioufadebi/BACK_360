<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\MailManagement\Http\Controllers\ContactController;
use Modules\MailManagement\Http\Controllers\MailItemController;
use Modules\MailManagement\Http\Controllers\MailCommentController;
use Modules\MailManagement\Http\Controllers\MailTreatmentController;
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

    // Ressource pour les contacts.
    Route::apiResource('contacts', ContactController::class);

    // Route de base pour la ressource MailItem
    Route::apiResource('mail-items', MailItemController::class);

    // Routes pour les actions spécifiques sur UN courrier
    Route::prefix('mail-items/{mail_item}')->name('mail-items.')->group(function() {
        Route::put('submit', [MailItemController::class, 'submit'])->name('submit');
        Route::put('disable', [MailItemController::class, 'disable'])->name('disable');
        Route::put('mark-as-read', [MailItemController::class, 'markAsRead'])->name('mark-as-read');

        // Ressources imbriquées appartenant à UN courrier
        Route::apiResource('history-logs', MailHistoryLogController::class);
        Route::apiResource('assignments', MailAssignmentController::class);
    });

    Route::get('mail-items/assignments/all', [MailAssignmentController::class, 'getAllMailAssignments']);
    
    // Routes pour les actions spécifiques sur UNE affectation
    Route::prefix('mail-assignments/{assignment}')->group(function () {
        Route::put('start-processing', [MailProcessingController::class, 'startProcessing']);
        Route::put('complete-processing', [MailProcessingController::class, 'completeProcessing']);
        Route::apiResource('treatments', MailTreatmentController::class)->scoped();
    });

    // Routes pour les actions spécifiques sur UN traitement/commentaire
    Route::prefix('mail-treatments/{treatment}')->group(function () {
        Route::put('validate', [MailTreatmentController::class, 'validateTreatment']);
        Route::apiResource('comments', MailCommentController::class)->scoped();
    });
    

});
