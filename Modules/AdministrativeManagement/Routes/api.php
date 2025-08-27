<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\AdministrativeManagement\Http\Controllers\EventController;
use Modules\AdministrativeManagement\Http\Controllers\MessageController;
use Modules\AdministrativeManagement\Http\Controllers\AnnounceController;
use Modules\AdministrativeManagement\Http\Controllers\DiscussionController;
use Modules\AdministrativeManagement\Http\Controllers\EventReportController;
use Modules\AdministrativeManagement\Http\Controllers\ServiceNoteController;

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

    // Routes pour les Notes de Service
    Route::apiResource('services-notes', ServiceNoteController::class);

    /*Route::prefix('services-notes')->group(function () {
        Route::get('{serviceNote}/reports', [ServiceNoteController::class, 'reportList']);
        Route::put('{serviceNote}/add-recipients', [ServiceNoteController::class, 'addRecipients']);
        Route::put('{serviceNote}/remove-recipients', [ServiceNoteController::class, 'removeRecipients']);
        Route::put('{serviceNote}/publish', [ServiceNoteController::class, 'publish']);
        Route::put('{serviceNote}/disable', [ServiceNoteController::class, 'disable']);
        Route::put('{serviceNote}/enable', [ServiceNoteController::class, 'enable']);
        Route::put('{serviceNote}/archive', [ServiceNoteController::class, 'archive']);
    });*/

    Route::put('services-notes/check-expired', [ServiceNoteController::class, 'checkExpiredNotes']);

    // Routes pour les Annonces
    Route::apiResource('announces', AnnounceController::class);

    Route::prefix('announces')->group(function () {
        Route::get('{announce}/reports', [AnnounceController::class, 'reportList']);
        Route::put('{announce}/publish', [AnnounceController::class, 'publish']);
        Route::put('{announce}/disable', [AnnounceController::class, 'disable']);
        Route::put('{announce}/enable', [AnnounceController::class, 'enable']);
        Route::put('{announce}/archive', [AnnounceController::class, 'archive']);
    });

    // Routes pour les Événements
    Route::apiResource('events', EventController::class);

    Route::prefix('events')->group(function () {
        Route::get('{event}/reports', [EventController::class, 'reportList']);
        Route::post('{event}/reports', [EventController::class, 'storeReport']);
        Route::put('{event}/publish', [EventController::class, 'publish']);
        Route::put('{event}/disable', [EventController::class, 'disable']);
        Route::put('{event}/enable', [EventController::class, 'enable']);
        Route::put('{event}/complete', [EventController::class, 'complete']);
        Route::post('{event}/participants', [EventController::class, 'addParticipants']);
        Route::delete('{event}/participants/{participantId}', [EventController::class, 'removeParticipant']);
    });

    // Routes pour les Rapports d'Événements
    Route::apiResource('events/{event}/reports', EventReportController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::put('events/{event}/reports/{reportId}/validate', [EventReportController::class, 'validateReport']);

    // Routes pour les Discussions
    Route::apiResource('discussions', DiscussionController::class);

    Route::prefix('discussions')->group(function () {
        Route::get('{discussion}/messages', [DiscussionController::class, 'getMessages']);
        Route::get('{discussion}/messages/{message}', [DiscussionController::class, 'getMessage']);
        Route::post('{discussion}/messages', [DiscussionController::class, 'sendMessage']);
        Route::put('{discussion}/messages/{message}/update', [DiscussionController::class, 'updateMessage']);
        Route::delete('{discussion}/messages/{message}/delete', [DiscussionController::class, 'deleteMessage']);
        Route::post('{discussion}/participants', [DiscussionController::class, 'addParticipants']);
        Route::delete('{discussion}/participants/{employee}', [DiscussionController::class, 'removeParticipant']);
        Route::delete('{discussion}/participants', [DiscussionController::class, 'removeParticipants']);
        Route::put('{discussion}/messages/{message}/mark-as-read', [MessageController::class, 'markMessageAsRead']);
        Route::put('{discussion}/messages/{message}/disable', [MessageController::class, 'disableMessage']);
        Route::put('{discussion}/messages/{message}/enable', [MessageController::class, 'enableMessage']);
        Route::get('{discussion}/search', [DiscussionController::class, 'searchMessages']);
        Route::put('{discussion}/archive', [DiscussionController::class, 'archive']);
        Route::get('{discussion}/unread-messages', [MessageController::class, 'getUnreadMessages']);
    });

    // Routes pour les Messages (ressource globale)
    Route::apiResource('messages', MessageController::class);
});

/*Route::prefix('v1')->middleware('auth:api')->group(function () {
    

    Route::get('services-notes/{serviceNote}/reports', [ServiceNoteController::class, 'reportList']);

   

    //add recipients to service_note
    Route::put('services-notes/{serviceNote}/add-recipients', [ServiceNoteController::class, 'addRecipients']);

    //remove recipient
    Route::put('services-notes/{serviceNote}/remove-recipients', [ServiceNoteController::class, 'removeRecipients']);


    Route::put('services-notes/{serviceNote}/publish', [ServiceNoteController::class, 'publish']);
    Route::put('services-notes/{serviceNote}/disable', [ServiceNoteController::class, 'disable']);
    Route::put('services-notes/{serviceNote}/enable', [ServiceNoteController::class, 'enable']);
    Route::put('services-notes/{serviceNote}/archive', [ServiceNoteController::class, 'archive']);
    Route::put('services-notes/check-expired', [ServiceNoteController::class, 'checkExpiredNotes']);

    // Annonces
    Route::apiResource('announces', AnnounceController::class);
    Route::get('announces/{announce}/reports', [AnnounceController::class, 'reportList']);
    Route::put('announces/{announce}/publish', [AnnounceController::class, 'publish']);
    Route::put('announces/{announce}/disable', [AnnounceController::class, 'disable']);
    Route::put('announces/{announce}/enable', [AnnounceController::class, 'enable']);
    Route::put('announces/{announce}/archive', [AnnounceController::class, 'archive']);

    // Événements
    Route::apiResource('events', EventController::class);
    Route::get('events/{event}/reports', [EventController::class, 'reportList']);
    Route::post('events/{event}/reports', [EventController::class, 'storeReport']);

    Route::apiResource('events/{event}/reports', EventReportController::class)->only(['index', 'show', 'update', 'destroy']);
    //Event report validated
    Route::put('events/{event}/reports/{reportId}/validate', [EventReportController::class, 'validateReport']);


    Route::put('events/{event}/publish', [EventController::class, 'publish']);
    Route::put('events/{event}/disable', [EventController::class, 'disable']);
    Route::put('events/{event}/enable', [EventController::class, 'enable']);
    Route::put('events/{event}/complete', [EventController::class, 'complete']);


    //ajout des participants
    Route::post('events/{event}/participants', [EventController::class, 'addParticipants']);


    Route::delete('events/{event}/participants/{participantId}', [EventController::class, 'removeParticipant']);


    Route::apiResource('discussions', DiscussionController::class);

    //Get messages of a discussion
    Route::get('discussions/{discussion}/messages', [DiscussionController::class, 'getMessages']);

    //un message de discussion
    Route::get('discussions/{discussion}/messages/{message}', [DiscussionController::class, 'getMessage']);

    //send message
    Route::post('discussions/{discussion}/messages', [DiscussionController::class, 'sendMessage']);
    //update message
    Route::put('discussions/{discussion}/messages/{message}/update', [DiscussionController::class, 'updateMessage']);
    //delete message
    Route::delete('discussions/{discussion}/messages/{message}/delete', [DiscussionController::class, 'deleteMessage']);

    //add participants
    Route::post('discussions/{discussion}/participants', [DiscussionController::class, 'addParticipants']);
    //remove participant
    Route::delete('discussions/{discussion}/participants/{employee}', [DiscussionController::class, 'removeParticipant']);
    //remove participants
    Route::delete('discussions/{discussion}/participants', [DiscussionController::class, 'removeParticipants']);

    //mark message as read
    Route::put('discussions/{discussion}/messages/{message}/mark-as-read', [MessageController::class, 'markMessageAsRead']);
    //disable & enable messages
    Route::put('discussions/{discussion}/messages/{message}/disable', [MessageController::class, 'disableMessage']);
    //enable message
    Route::put('discussions/{discussion}/messages/{message}/enable', [MessageController::class, 'enableMessage']);

    Route::get('discussions/{discussion}/search', [DiscussionController::class, 'searchMessages']);

    Route::put('discussions/{discussion}/archive', [DiscussionController::class, 'archive']);

    Route::get('discussions/{discussion}/unread-messages', [MessageController::class, 'getUnreadMessages']);

    Route::apiResource('messages', MessageController::class);

     // Notes de service
     Route::apiResource('services-notes', ServiceNoteController::class);

});*/
