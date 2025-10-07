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


   Route::get('mail-items/assigned-to-me', [MailItemController::class, 'getAssignedToMeMailItems']);

   // Ressource de base pour les MailItems
   Route::apiResource('mail-items', MailItemController::class);

   // Routes spécifiques pour UN courrier
   Route::prefix('mail-items/{mail_item}')->name('mail-items.')->group(function () {

       // Soumettre un courrier
       Route::put('submit', [MailItemController::class, 'submit'])->name('submit');

       // Clôturer définitivement le traitement d'un courrier.
       Route::put('close', [MailItemController::class, 'close']);

       // Ressources imbriquées appartenant à UN courrier
       Route::apiResource('history-logs', MailHistoryLogController::class);
       Route::apiResource('assignments', MailAssignmentController::class);
       Route::apiResource('treatments', MailTreatmentController::class);

       // Transmettre une courrier : reaffectation
      //Route::post('forward', [MailAssignmentController::class, 'forwardAssignment']);
       // Un supérieur retourne un traitement à l'agent pour correction
      //Route::put('return', [MailItemController::class, 'return']);
   });

    Route::prefix('mail-assignments/{assignment}')->group(function () {
        // Action de déléguer/transmettre une affectation à d'autres personnes
        Route::post('forward', [MailAssignmentController::class, 'forwardAssignment']);
    });

   Route::prefix('mail-treatments/{treatment}')->group(function () {

        //soumettre pour validation :
        Route::put('submit-for-validation', [MailTreatmentController::class, 'submitForValidation']);

       Route::put('validate', [MailTreatmentController::class, 'validateTreatment']);
       // Un supérieur retourne un traitement à l'agent pour correction
       Route::put('return', [MailTreatmentController::class, 'return']);
   });


});
