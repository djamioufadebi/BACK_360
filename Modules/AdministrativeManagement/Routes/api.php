<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\AdministrativeManagement\Http\Controllers\EventController;
use Modules\AdministrativeManagement\Http\Controllers\AnnounceController;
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
    Route::put('services-notes/{uuid}/publish', [ServiceNoteController::class, 'publish'])->name('services-notes.publish');
    Route::put('services-notes/{uuid}/disable', [ServiceNoteController::class, 'disable'])->name('services-notes.disable');
    Route::put('services-notes/{uuid}/enable', [ServiceNoteController::class, 'enable'])->name('services-notes.enable');

    // Annonces
    Route::apiResource('announces', AnnounceController::class)->except(['show']);
    Route::get('announces/{slug}', [AnnounceController::class, 'show'])->name('announces.show');
    Route::put('announces/{slug}/publish', [AnnounceController::class, 'publish'])->name('announces.publish');
    Route::put('announces/{slug}/disable', [AnnounceController::class, 'disable'])->name('announces.disable');
    Route::put('announces/{slug}/archive', [AnnounceController::class, 'archive'])->name('announces.archive');

    // Événements
    Route::apiResource('events', EventController::class)->except(['show']);
    Route::get('events/{uuid}', [EventController::class, 'show'])->name('events.show');
    Route::post('events/{uuid}/reports', [EventController::class, 'storeReport']);
    Route::apiResource('events/{uuid}/reports', EventReportController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::put('events/{uuid}/publish', [EventController::class, 'publish'])->name('events.publish');
    Route::put('events/{uuid}/disable', [EventController::class, 'disable'])->name('events.disable');
    Route::put('events/{uuid}/complete', [EventController::class, 'complete'])->name('events.complete');

    // Middleware d'authentification si nécessaire
    Route::middleware('auth:sanctum')->group(function () {
        // Routes protégées ici si besoin
    });
});
/*Route::prefix('v1')->middleware('auth:api')->group(function () {

    // Notes de service
    Route::apiResource('services-notes', ServiceNoteController::class)
        ->except(['show']); // Pas de show direct, géré par UUID
    Route::get('services-notes/{uuid}', [ServiceNoteController::class, 'show'])->name('services-notes.show');

    // Annonces
    Route::apiResource('announces', AnnounceController::class)
        ->except(['show']); // Géré par slug
    Route::get('announces/{slug}', [AnnounceController::class, 'show'])->name('announces.show');

    // Événements
    Route::apiResource('events', EventController::class)->except(['show']);

    Route::get('events/{uuid}', [EventController::class, 'show'])->name('events.show');

    Route::post('events/{uuid}/reports', [EventController::class, 'storeReport']);

    Route::apiResource('events/{event}/reports', EventReportController::class)->only(['index', 'show', 'update', 'destroy']);


    Route::put('services-notes/{uuid}/publish', [ServiceNoteController::class, 'publish'])->name('services-notes.publish');
    Route::put('services-notes/{uuid}/disable', [ServiceNoteController::class, 'disable'])->name('services-notes.disable');
    Route::put('services-notes/{uuid}/enable', [ServiceNoteController::class, 'enable'])->name('services-notes.enable');

    Route::put('announces/{slug}/publish', [AnnounceController::class, 'publish'])->name('announces.publish');
    Route::put('announces/{slug}/disable', [AnnounceController::class, 'disable'])->name('announces.disable');
    Route::put('announces/{slug}/archive', [AnnounceController::class, 'archive'])->name('announces.archive');

    Route::put('events/{uuid}/publish', [EventController::class, 'publish'])->name('events.publish');
    Route::put('events/{uuid}/disable', [EventController::class, 'disable'])->name('events.disable');
    Route::put('events/{uuid}/complete', [EventController::class, 'complete'])->name('events.complete');

    // Middleware d'authentification si nécessaire
    Route::middleware('auth:sanctum')->group(function () {
        // Routes protégées ici si besoin
    });

});*/
