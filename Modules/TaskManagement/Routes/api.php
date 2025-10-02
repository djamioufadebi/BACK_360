<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\TaskManagement\Http\Controllers\CommentController;
use Modules\TaskManagement\Http\Controllers\TaskCommentController;
use Modules\TaskManagement\Http\Controllers\TaskController;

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

    Route::apiResource('tasks', TaskController::class);
    Route::resource('tasks.comments', TaskCommentController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});
