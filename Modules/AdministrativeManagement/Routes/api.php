<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

    // Routes pour les services notes
    //Route::apiResource('notes', ServiceNoteController::class);

});

Route::middleware('auth:api')->get('/administrativemanagement', function (Request $request) {
    return $request->user();
});
