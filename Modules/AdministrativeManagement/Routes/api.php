<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\HRManagement\Http\Controllers\DashboardStatController;
use Modules\AdministrativeManagement\Http\Controllers\EventController;
use Modules\AdministrativeManagement\Http\Controllers\MessageController;
use Modules\AdministrativeManagement\Http\Controllers\AnnounceController;
use Modules\AdministrativeManagement\Http\Controllers\DiscussionController;
use Modules\AdministrativeManagement\Http\Controllers\EventReportController;
use Modules\AdministrativeManagement\Http\Controllers\ServiceNoteController;
use Modules\AdministrativeManagement\Http\Controllers\AdministrativeDashboardStatController;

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
    Route::apiResource('service-notes', ServiceNoteController::class);

    Route::get('administrative/stats', [AdministrativeDashboardStatController::class, 'getDashboardStats']);

    // stats des 5 dernières announces
    Route::get('/announces/stats', [AnnounceController::class, 'getRecentAnnounces']);
    Route::get('/events/stats', [EventController::class, 'getRecentEvents']);

    Route::prefix('service-notes')->group(function () {
        Route::put('{service_note}/add-recipients', [ServiceNoteController::class, 'addRecipients']);
        Route::put('{service_note}/remove-recipients', [ServiceNoteController::class, 'removeRecipients']);
        Route::put('{service_note}/publish', [ServiceNoteController::class, 'publish']);
        //annuler
        Route::put('{service_note}/cancel', [ServiceNoteController::class, 'cancel']);

        Route::put('{service_note}/disable', [ServiceNoteController::class, 'disable']);
        Route::put('{service_note}/archive', [ServiceNoteController::class, 'archive']);
    });

    Route::put('service-notes/check-expired', [ServiceNoteController::class, 'checkExpiredNotes']);

    // Routes pour les Annonces
    Route::apiResource('announces', AnnounceController::class);

    Route::prefix('announces')->group(function () {
        Route::get('{announce}/reports', [AnnounceController::class, 'reportList']);
        Route::put('{announce}/publish', [AnnounceController::class, 'publish']);
        Route::put('{announce}/cancel', [AnnounceController::class, 'cancel']);

        Route::put('{announce}/disable', [AnnounceController::class, 'disable']);
        Route::put('{announce}/archive', [AnnounceController::class, 'archive']);
    });

    // Routes pour les Événements
    Route::apiResource('events', EventController::class);

    Route::prefix('events')->group(function () {

        Route::put('{event}/publish', [EventController::class, 'publish']);
        Route::put('{event}/cancel', [EventController::class, 'cancel']);
        Route::put('{event}/disable', [EventController::class, 'disable']);
        Route::put('{event}/complete', [EventController::class, 'complete']);
        Route::post('{event}/participants', [EventController::class, 'addParticipants']);
        Route::delete('{event}/participants/{participantId}', [EventController::class, 'removeParticipant']);
    });

    // Routes pour les Rapports d'Événements (ressource nestée)
    Route::apiResource('events/{event}/reports', EventReportController::class);

    //generer le pdf de rapport d'evenement
    Route::get('reports/{report}/pdf', [EventReportController::class, 'generateReportPdf']);

    Route::prefix('events/{event}/reports')->group(function () {
        Route::put('{report}/validate', [EventReportController::class, 'validateReport']);
    });

    // Routes pour les Discussions
    Route::apiResource('discussions', DiscussionController::class);

    Route::prefix('discussions')->group(function () {
        Route::put('{discussion}/disable', [DiscussionController::class, 'disable']);
        Route::put('{discussion}/archive', [DiscussionController::class, 'archive']);
        Route::post('{discussion}/participants', [DiscussionController::class, 'addParticipants']);
        Route::delete('{discussion}/participants', [DiscussionController::class, 'removeParticipants']);

        // Routes imbriquées pour les Messages
        Route::apiResource('{discussion}/messages', MessageController::class);

        Route::put('{discussion}/messages/{message}/mark-as-read', [MessageController::class, 'markMessageAsRead']);
        Route::put('{discussion}/messages/{message}/disable', [MessageController::class, 'disable']);

        // Recherche de messages
        Route::get('{discussion}/search', [DiscussionController::class, 'searchMessages']);
        Route::get('{discussion}/unread-messages', [MessageController::class, 'getUnreadMessages']);
    });

    Route::get('/dashboard/statistics', [DashboardStatController::class, 'dashboardStatistics']);
});

Route::get('v1/events/{eventUuid}/reports/{reportUuid}/pdf', [EventReportController::class, 'downloadReportPdf'])
    ->name('events.reports.pdf');
