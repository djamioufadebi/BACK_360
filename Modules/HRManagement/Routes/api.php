<?php

use Illuminate\Support\Facades\Route;
use Modules\HRManagement\Http\Controllers\GroupController;
use Modules\HRManagement\Http\Controllers\DepartmentController;
use Modules\HRManagement\Http\Controllers\Employee\EmployeeController;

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

    Route::get('/departments/{department}', [DepartmentController::class, 'show']);
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit']);
    Route::put('/departments/{department}', [DepartmentController::class, 'update']);
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy']);

    Route::post('/departments', [DepartmentController::class, 'store']);
    Route::get('/departments', [DepartmentController::class, 'index']);
    //addemployee to department
    Route::post('/departments/{department}/employees', [DepartmentController::class, 'addEmployee']);

    // Routes pour les employés
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::post('/employees', [EmployeeController::class, 'store']);
    Route::get('/employees/{employee}', [EmployeeController::class, 'show']);
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit']);
    Route::put('/employees/{employee}', [EmployeeController::class, 'update']);
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy']);



    // Routes existantes pour departments et employees...
    Route::apiResource('groups', GroupController::class);

    // Gestion des employés dans les groupes
    Route::post('/groups/{group}/employees', [GroupController::class, 'addEmployeeToGroup']);

    Route::delete('/groups/{group}/employees/{employee}', [GroupController::class, 'removeEmployeeFromGroup'])->name('groups.remove-employee');

    Route::delete('/groups/{group}/employees', [GroupController::class, 'removeEmployeesFromGroup'])->name('groups.remove-employees');
});
