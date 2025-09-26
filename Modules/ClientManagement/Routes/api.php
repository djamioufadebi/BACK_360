<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\ClientManagement\Http\Controllers\ClientController;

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
        Route::post('clients/{client}/type', [ClientController::class, 'setClientType']);
        Route::post('clients/{client}/category', [ClientController::class, 'setClientCategory']);

        Route::apiResource('clients', ClientController::class)->only(['index', 'show', 'store', 'update', 'destroy']);


    });