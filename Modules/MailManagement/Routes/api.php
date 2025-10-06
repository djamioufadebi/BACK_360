<?php

use Illuminate\Support\Facades\Route;
use Modules\MailManagement\Http\Controllers\ContactController;
use Modules\MailManagement\Http\Controllers\MailItemController;
use Modules\MailManagement\Http\Controllers\MailTreatmentController;
use Modules\MailManagement\Http\Controllers\MailAssignmentController;
use Modules\MailManagement\Http\Controllers\MailHistoryLogController;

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

   // Routes globales pour les mails
   Route::get('mail-items/stats', [MailItemController::class, 'stats']);
   Route::get('mail-items/assigned', [MailItemController::class, 'getAssignedMailItems']);
   Route::get('mail-items/assignments/all', [MailAssignmentController::class, 'getAllMailAssignments']);

   // Ressource de base pour les MailItems
   Route::apiResource('mail-items', MailItemController::class);

   // Routes spécifiques pour UN courrier
   Route::prefix('mail-items/{mail_item}')->name('mail-items.')->group(function () {

       // Soumettre un courrier
       Route::put('submit', [MailItemController::class, 'submit'])->name('submit');

       // Clôturer définitivement le traitement d'un courrier.
       Route::put('close', [MailItemController::class, 'close']);

       // Désactiver un courrier
       Route::put('disable', [MailItemController::class, 'disable'])->name('disable');

       // Marquer un courrier comme lu
       Route::put('mark-as-read', [MailItemController::class, 'markAsRead'])->name('mark-as-read');

       // Ressources imbriquées appartenant à UN courrier
       Route::apiResource('history-logs', MailHistoryLogController::class);
       Route::apiResource('assignments', MailAssignmentController::class);
       Route::apiResource('treatments', MailTreatmentController::class);

       // Transmettre une courrier
    //    Route::post('mail-items/{mail_item}/forward', [MailAssignmentController::class, 'forwardAssignment']);

       // Un supérieur retourne un traitement à l'agent pour correction
       Route::put('return', [MailItemController::class, 'return']);
   });

    Route::prefix('mail-assignments/{assignment}')->group(function () {
        Route::post('forward', [MailAssignmentController::class, 'forwardAssignment']);
    });

   // Routes pour les actions spécifiques sur UN traitement/commentaire
   Route::prefix('mail-treatments/{treatment}')->group(function () {
       Route::put('validate', [MailTreatmentController::class, 'validateTreatment']);
   });
});
