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
    Route::get('services-notes/{serviceNote}/reports', [ServiceNoteController::class, 'show'])->name('services-notes.show');

    //add recipients to service_note
    Route::put('services-notes/{serviceNote}/add-recipients', [ServiceNoteController::class, 'addRecipients'])->name('services-notes.add-recipients');

    //remove recipient
    Route::put('services-notes/{serviceNote}/remove-recipients', [ServiceNoteController::class, 'removeRecipients'])->name('services-notes.remove-recipients');


    Route::put('services-notes/{serviceNote}/publish', [ServiceNoteController::class, 'publish'])->name('services-notes.publish');
    Route::put('services-notes/{serviceNote}/disable', [ServiceNoteController::class, 'disable'])->name('services-notes.disable');
    Route::put('services-notes/{serviceNote}/enable', [ServiceNoteController::class, 'enable'])->name('services-notes.enable');
    Route::put('services-notes/{serviceNote}/archive', [ServiceNoteController::class, 'archive'])->name('services-notes.archive');
    ///api/services-notes/check-expired
    Route::put('services-notes/check-expired', [ServiceNoteController::class, 'checkExpiredNotes'])->name('services-notes.check-expired');

    // Annonces
    Route::apiResource('announces', AnnounceController::class)->except(['show']);
    Route::get('announces/{announce}/reports', [AnnounceController::class, 'show'])->name('announces.show');
    Route::put('announces/{announce}/publish', [AnnounceController::class, 'publish'])->name('announces.publish');
    Route::put('announces/{announce}/disable', [AnnounceController::class, 'disable'])->name('announces.disable');
    Route::put('announces/{announce}/enable', [AnnounceController::class, 'enable'])->name('announces.enable');
    Route::put('announces/{announce}/archive', [AnnounceController::class, 'archive'])->name('announces.archive');

    // Événements
    Route::apiResource('events', EventController::class)->except(['show']);
    Route::get('events/{event}/reports', [EventController::class, 'show'])->name('events.show');
    Route::post('events/{event}/reports', [EventController::class, 'storeReport']);

    Route::apiResource('events/{event}/reports', EventReportController::class)->only(['index', 'show', 'update', 'destroy']);
    //Event report validated
    Route::put('events/{event}/reports/{reportId}/validate', [EventReportController::class, 'validateReport'])->name('events.reports.validate');


    Route::put('events/{event}/publish', [EventController::class, 'publish'])->name('events.publish');
    Route::put('events/{event}/disable', [EventController::class, 'disable'])->name('events.disable');
    Route::put('events/{event}/enable', [EventController::class, 'enable'])->name('events.enable');
    Route::put('events/{event}/complete', [EventController::class, 'complete'])->name('events.complete');


    //ajout des participants
    Route::post('events/{event}/participants', [EventController::class, 'addParticipants'])->name('events.participants.add');


    Route::delete('events/{event}/participants/{participantId}', [EventController::class, 'removeParticipant'])->name('events.participants.remove');


    Route::apiResource('discussions', DiscussionController::class)->except(['create']);

    //Get messages of a discussion
    Route::get('discussions/{discussion}/messages', [DiscussionController::class, 'getMessages'])->name('discussions.messages');

    //un message de discussion
    Route::get('discussions/{discussion}/messages/{message}', [DiscussionController::class, 'getMessage'])->name('discussions.messages.show');

    //send message
    Route::post('discussions/{discussion}/messages', [DiscussionController::class, 'sendMessage'])->name('discussions.messages.send');
    //update message
    Route::put('discussions/{discussion}/messages/{message}/update', [DiscussionController::class, 'updateMessage'])->name('discussions.messages.update');
    //delete message
    Route::delete('discussions/{discussion}/messages/{message}/delete', [DiscussionController::class, 'deleteMessage'])->name('discussions.messages.delete');

    //add participants
    Route::post('discussions/{discussion}/participants', [DiscussionController::class, 'addParticipants'])->name('discussions.add_participants');
    //remove participant
    Route::delete('discussions/{discussion}/participants/{employee}', [DiscussionController::class, 'removeParticipant'])->name('discussions.remove_participant');
    //remove participants
    Route::delete('discussions/{discussion}/participants', [DiscussionController::class, 'removeParticipants'])
        ->name('discussions.remove_participants');

    //mark message as read
    Route::put('discussions/{discussion}/messages/{message}/mark-as-read', [MessageController::class, 'markMessageAsRead'])->name('discussions.messages.mark_as_read');
    //disable & enable messages
    Route::put('discussions/{discussion}/messages/{message}/disable', [MessageController::class, 'disableMessage'])->name('discussions.messages.disable');
    //enable message
    Route::put('discussions/{discussion}/messages/{message}/enable', [MessageController::class, 'enableMessage'])->name('discussions.messages.enable');

    Route::get('discussions/{discussion}/search', [DiscussionController::class, 'searchMessages'])->name('discussions.search_messages');

    Route::put('discussions/{discussion}/archive', [DiscussionController::class, 'archive'])->name('discussions.archive');

    Route::get('discussions/{discussion}/unread-messages', [MessageController::class, 'getUnreadMessages'])->name('discussions.unread_messages');

    Route::apiResource('messages', MessageController::class)->except(['create']);
});
