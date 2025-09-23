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
    Route::prefix('mail-assignments/{assignment}')->name('mail-assignments.')->group(function () {
        Route::put('start-processing', [MailProcessingController::class, 'startProcessing'])->name('start-processing');
        Route::put('complete-processing', [MailProcessingController::class, 'completeProcessing'])->name('complete-processing');
        Route::post('treatments', [MailProcessingController::class, 'storeTreatment'])->name('treatments.store');
    });

});
