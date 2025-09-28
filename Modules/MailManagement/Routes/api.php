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

        //Reciupérer les mails affectué d'un utilisateurs
        Route::get('assigned', [MailItemController::class, 'getAssignedMailItems']);

    // Routes pour les actions spécifiques sur UN courrier
    Route::prefix('mail-items/{mail_item}')->name('mail-items.')->group(function() {
        Route::put('submit', [MailItemController::class, 'submit'])->name('submit');
        Route::put('disable', [MailItemController::class, 'disable'])->name('disable');
        Route::put('mark-as-read', [MailItemController::class, 'markAsRead'])->name('mark-as-read');

        // Ressources imbriquées appartenant à UN courrier
        Route::apiResource('history-logs', MailHistoryLogController::class);
        Route::apiResource('assignments', MailAssignmentController::class);

        //route pour soumettre le traitement à ....(à celui qui le lui a affecté)
        Route::post('/reassignment', [MailAssignmentController::class, 'reassignment']);

        
        // Un agent transmet son traitement à un supérieur pour validation
        Route::put('forward', [MailAssignmentController::class, 'forwardTreatment']);

        Route::apiResource('treatments', MailTreatmentController::class);

        // Un supérieur retourne un traitement à l'agent pour correction
        Route::put('return', [MailTreatmentController::class, 'returnTreatment']);


         // Clôturer définitivement le traitement d'un courrier.
         Route::put('close', [MailItemController::class, 'close']);

    });

    Route::get('mail-items/assignments/all', [MailAssignmentController::class, 'getAllMailAssignments']);
    
    // Routes pour les actions spécifiques sur UN traitement/commentaire
    Route::prefix('mail-treatments/{treatment}')->group(function () {
        Route::put('validate', [MailTreatmentController::class, 'validateTreatment']);
    });

});
