<?php

use Illuminate\Support\Facades\Route;
use Modules\MailManagement\Http\Controllers\BasketController;
use Modules\MailManagement\Http\Controllers\ContactController;
use Modules\MailManagement\Http\Controllers\MailItemController;
use Modules\MailManagement\Http\Controllers\MailStatController;
use Modules\MailManagement\Http\Controllers\MailNatureController;
use Modules\MailManagement\Http\Controllers\DocumentTypeController;
use Modules\MailManagement\Http\Controllers\MailTreatmentController;
use Modules\MailManagement\Http\Controllers\MailAssignmentController;
use Modules\MailManagement\Http\Controllers\MailHistoryLogController;


Route::prefix('v1')->middleware('auth:api')->group(function () {

    // Ressource pour les contacts.
    Route::apiResource('contacts', ContactController::class);

    // Routes globales pour les mails
    Route::get('mail-items/stats', [MailItemController::class, 'stats']);

    
    Route::get('mails/stats', [MailStatController::class, 'getDashboardStats']);


    Route::get('mail-items/assigned-to-me', [MailItemController::class, 'getAssignedToMeMailItems']);

    Route::apiResource('mail-natures', MailNatureController::class);

    // Ressource de base pour les MailItems
    Route::apiResource('mail-items', MailItemController::class);

    // Routes spécifiques pour UN courrier
    Route::prefix('mail-items/{mail_item}')->name('mail-items.')->group(function () {

        //endpoint pour finaliser le courrier sortant et ajouter la décharge après l'envoi au destinataire
        Route::match(['POST', 'PUT'], 'finalise', [MailItemController::class, 'finalise']);

        //endpoints pour retourner le courrier depart soumis à celui qui l'a créé et soumis pour correction eventuelles par l'assistant de direction
        //PUT api/v1/mail-items/{mail_item}/return-for-correction
        Route::put('return-for-correction', [MailItemController::class, 'returnForCorrection']);

        // Soumettre un courrier
        Route::put('submit', [MailItemController::class, 'submit'])->name('submit');

        // Clôturer définitivement le traitement d'un courrier.
        Route::put('close', [MailItemController::class, 'close']);

        //marquer comme envoyé
        Route::put('send', [MailItemController::class, 'send']);

        //Route::put('return', [MailItemController::class, 'return']);

        // Transmettre un courrier sortant à l’assistant(e) de direction
        Route::put('transmit-to-assistant', [MailItemController::class, 'transmitToAssistant']);

        Route::apiResource('history-logs', MailHistoryLogController::class);
        Route::apiResource('assignments', MailAssignmentController::class);
        Route::apiResource('treatments', MailTreatmentController::class);

        //ajouter pièces jointes au courrier comme projet de réponse
        Route::post('add-attachments', [MailItemController::class, 'addAttachments']);

        // Contexte de réponse
        Route::get('reply-context', [MailItemController::class, 'replyContext']);
    });

    Route::prefix('mail-assignments/{assignment}')->group(function () {
        Route::post('forward', [MailAssignmentController::class, 'forwardAssignment']);
    });

    Route::prefix('mail-treatments/{treatment}')->group(function () {

        //soumettre pour validation :
        Route::put('submit-for-validation', [MailTreatmentController::class, 'submitForValidation']);

        Route::put('validate', [MailTreatmentController::class, 'validateTreatment']);
    });

    Route::prefix('baskets/{basket}')->group(function () {
        Route::get('items', [BasketController::class, 'items']);
        Route::post('toggle-favorite', [BasketController::class, 'toggleFavorite']);

    });

    Route::apiResource('baskets', BasketController::class);
    Route::get('baskets-favorites', [BasketController::class, 'favorites']);
    Route::prefix('baskets/{basket}')->group(function () {
        //GET api/v1/baskets/{basket}/assigned
        Route::get('/assigned', [BasketController::class, 'assigned']);
        //GET api/v1/baskets/{basket}/submitted
        Route::get('/submitted', [BasketController::class, 'submitted']);
        //GET api/v1/baskets/{basket}/in-progress
        Route::get('/in-progress', [BasketController::class, 'inProgress']);
        //GET api/v1/baskets/{basket}/completed
        Route::get('/completed', [BasketController::class, 'completed']);
        //GET api/v1/baskets/{basket}/sent
        Route::get('/sent', [BasketController::class, 'sent']);
        //GET api/v1/baskets/{basket}/returned
        Route::get('/returned', [BasketController::class, 'returned']);
        //GET api/v1/baskets/{basket}/draft
        Route::get('/draft', [BasketController::class, 'draft']);
        //GET api/v1/baskets/{basket}/finalised
        Route::get('/finalised', [BasketController::class, 'finalised']);
        //GET api/v1/baskets/{basket}/indexed-incoming
        Route::get('/indexed-incoming', [BasketController::class, 'indexedIncoming']);
        //GET api/v1/baskets/{basket}/indexed-outgoing
        Route::get('/indexed-outgoing', [BasketController::class, 'indexedOutgoing']);
        //GET api/v1/baskets/{basket}/overdue
        //Route::get('/overdue', [BasketController::class, 'overdue']);
    });
});
