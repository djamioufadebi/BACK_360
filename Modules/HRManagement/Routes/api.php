<?php

use Illuminate\Support\Facades\Route;
use Modules\HRManagement\Http\Controllers\DepartmentController;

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
Route::prefix('v1/admin')->group(function () {
    Route::post('/departments', [DepartmentController::class, 'store']);
});
