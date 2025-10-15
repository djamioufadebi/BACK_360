<?php

use Illuminate\Support\Facades\Route;
use App\Modules\TaskManagement\Http\Controllers\TaskPlanningController;
use Modules\AccessManagement\Http\Controllers\AccessManagementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//
Route::get('/pdf', [AccessManagementController::class, 'generatePdf']);
