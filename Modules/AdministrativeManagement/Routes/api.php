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
    Route::get('services-notes/{uuid}', [ServiceNoteController::class, 'show'])->name('services-notes.show');

    //add recipients to service_note
    Route::put('services-notes/{uuid}/add-recipients', [ServiceNoteController::class, 'addRecipients'])->name('services-notes.add-recipients');
    //remove recipient
    Route::put('services-notes/{uuid}/remove-recipients', [ServiceNoteController::class, 'removeRecipients'])->name('services-notes.remove-recipients');


    Route::put('services-notes/{uuid}/publish', [ServiceNoteController::class, 'publish'])->name('services-notes.publish');
    Route::put('services-notes/{uuid}/disable', [ServiceNoteController::class, 'disable'])->name('services-notes.disable');
    Route::put('services-notes/{uuid}/enable', [ServiceNoteController::class, 'enable'])->name('services-notes.enable');
    Route::put('services-notes/{uuid}/archive', [ServiceNoteController::class, 'archive'])->name('services-notes.archive');
    ///api/services-notes/check-expired
    Route::put('services-notes/check-expired', [ServiceNoteController::class, 'checkExpiredNotes'])->name('services-notes.check-expired');

    // Annonces
    Route::apiResource('announces', AnnounceController::class)->except(['show']);
    Route::get('announces/{uuid}', [AnnounceController::class, 'show'])->name('announces.show');
    Route::put('announces/{uuid}/publish', [AnnounceController::class, 'publish'])->name('announces.publish');
    Route::put('announces/{uuid}/disable', [AnnounceController::class, 'disable'])->name('announces.disable');
    Route::put('announces/{uuid}/enable', [AnnounceController::class, 'enable'])->name('announces.enable');
    Route::put('announces/{uuid}/archive', [AnnounceController::class, 'archive'])->name('announces.archive');

    // Événements
    Route::apiResource('events', EventController::class)->except(['show']);
    Route::get('events/{uuid}', [EventController::class, 'show'])->name('events.show');
    Route::post('events/{uuid}/reports', [EventController::class, 'storeReport']);

    Route::apiResource('events/{uuid}/reports', EventReportController::class)->only(['index', 'show', 'update', 'destroy']);
    //Event report validated
    Route::put('events/{uuid}/reports/{reportId}/validate', [EventReportController::class, 'validateReport'])->name('events.reports.validate');


    Route::put('events/{uuid}/publish', [EventController::class, 'publish'])->name('events.publish');
    Route::put('events/{uuid}/disable', [EventController::class, 'disable'])->name('events.disable');
    Route::put('events/{uuid}/enable', [EventController::class, 'enable'])->name('events.enable');
    Route::put('events/{uuid}/complete', [EventController::class, 'complete'])->name('events.complete');


    //ajout des participants
    Route::post('events/{uuid}/participants', [EventController::class, 'addParticipants'])->name('events.participants.add');


    Route::delete('events/{uuid}/participants/{participantId}', [EventController::class, 'removeParticipant'])->name('events.participants.remove');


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
