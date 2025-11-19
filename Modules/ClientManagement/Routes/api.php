<?php

use Illuminate\Support\Facades\Route;
use Modules\ClientManagement\Http\Controllers\AppointmentController;
use Modules\ClientManagement\Http\Controllers\BannerController;
use Modules\ClientManagement\Http\Controllers\ClientManagementController;
use Modules\ClientManagement\Http\Controllers\ContentController;
use Modules\ClientManagement\Http\Controllers\MessageController;
use Modules\ClientManagement\Http\Controllers\ProspectingController;
use Modules\ClientManagement\Http\Controllers\Public\PublicClientController;
use Modules\ClientManagement\Http\Controllers\Public\PublicClientStatsController;
use Modules\ClientManagement\Http\Controllers\Public\PublicTicketController;
use Modules\ClientManagement\Http\Controllers\SegmentController;
use Modules\ClientManagement\Http\Controllers\TestimonialController;
use Modules\ClientManagement\Http\Controllers\TicketController;
use Modules\ClientManagement\Http\Controllers\WalletMovementController;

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

Route::prefix('v1/admin')
    ->middleware('auth:api')
    ->group(function () {
        Route::get('prospecting-client-types', [ProspectingController::class, 'clientTypes']);

        Route::post('clients/{client}/type', [ClientManagementController::class, 'setClientType']);
        Route::post('clients/{client}/category', [ClientManagementController::class, 'setClientCategory']);

        Route::apiResource('clients', ClientManagementController::class)
            ->only(['index', 'show', 'store', 'update', 'destroy']);

        // Routes pour les mouvements d'un portefeuille
        Route::post('wallets/{wallet}/wallet-movements', [WalletMovementController::class, 'store']);
        Route::get('wallets/{wallet}/wallet-movements', [WalletMovementController::class, 'index']);
        Route::delete('wallets/{wallet}/wallet-movements/{wallet_movement}', [WalletMovementController::class, 'destroy']);

        Route::apiResource('prospectings', ProspectingController::class);

        Route::put('segments/{segment}/status', [SegmentController::class, 'changeStatus'])->name('segment.status');
        Route::apiResource('segments', SegmentController::class);

        Route::post('appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])->name('appointment.confirmation');
        Route::put('appointments/{appointment}/state', [AppointmentController::class, 'setState'])->name('appointment.state');
        Route::apiResource('appointments', AppointmentController::class);

        Route::put('client_messages/{message}/publish', [MessageController::class, 'publish'])->name('message.publish');
        Route::apiResource('client_messages', MessageController::class);

        Route::get('banners/types', [BannerController::class, 'bannerTypes'])->name('banner.types');
        Route::get('banners/locations', [BannerController::class, 'bannerLocations'])->name('banner.locations');
        Route::put('banners/{banner}/status', [BannerController::class, 'setStatus'])->name('banner.status');
        Route::apiResource('banners', BannerController::class);

        Route::put('testimonials/{testimonial}/status', [TestimonialController::class, 'setStatus'])->name('testimonial.status');
        Route::apiResource('testimonials', TestimonialController::class);

        Route::get('tickets/{ticket}', [TicketController::class, 'show']);
        Route::put('tickets/{ticket}/status', [TicketController::class, 'setStatus'])->name('ticket.status');
        Route::get('tickets', [TicketController::class, 'index']);

        Route::put('contents/{content}/status', [ContentController::class, 'setStatus'])->name('content.status');
        Route::apiResource('contents', ContentController::class);
    });



Route::prefix('v1/public')->group(function () {
    Route::post('clients', [PublicClientController::class, 'store']);
    Route::get('clients/stats/{client}', [PublicClientStatsController::class, 'stats']);
    
    Route::get('tickets/{ticket}', [PublicTicketController::class, 'show'])->middleware('auth:api');
    Route::put('tickets/{ticket}', [PublicTicketController::class, 'update'])->middleware('auth:api');
    Route::post('tickets', [PublicTicketController::class, 'store'])->middleware('auth:api');
    Route::get('tickets', [PublicTicketController::class, 'index'])->middleware('auth:api');
    Route::delete('tickets', [PublicTicketController::class, 'destroy'])->middleware('auth:api');

});
