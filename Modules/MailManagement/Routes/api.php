<?php

use Modules\MailManagement\Http\Controllers\MailItemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\MailManagement\Http\Controllers\ContactController;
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

    Route::apiResource('contacts', ContactController::class);

    Route::apiResource('mail-items', MailItemController::class);

    Route::prefix('mail-items')->group(function () {
        Route::put('{mailItem}/disable', [MailItemController::class, 'disable']);
        Route::put('{mailItem}/mark-as-read', [MailItemController::class, 'markAsRead']);

        Route::apiResource('{mailItem}/assignments', MailAssignmentController::class);
    });

    Route::prefix('mail-items')->group(function () {
        Route::apiResource('{mailItem}/history-logs', MailHistoryLogController::class);
    });
});
