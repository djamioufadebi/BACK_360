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
    // Notes de service
    Route::apiResource('services-notes', ServiceNoteController::class)->except(['show']);

    Route::get('services-notes/{serviceNote}/reports', [ServiceNoteController::class, 'show']);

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
    Route::apiResource('announces', AnnounceController::class)->except(['show']);
    Route::get('announces/{announce}/reports', [AnnounceController::class, 'show']);
    Route::put('announces/{announce}/publish', [AnnounceController::class, 'publish']);
    Route::put('announces/{announce}/disable', [AnnounceController::class, 'disable']);
    Route::put('announces/{announce}/enable', [AnnounceController::class, 'enable']);
    Route::put('announces/{announce}/archive', [AnnounceController::class, 'archive']);

    // Événements
    Route::apiResource('events', EventController::class)->except(['show']);
    Route::get('events/{event}/reports', [EventController::class, 'show']);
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


    Route::apiResource('discussions', DiscussionController::class)->except(['create']);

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

    Route::apiResource('messages', MessageController::class)->except(['create']);
});
