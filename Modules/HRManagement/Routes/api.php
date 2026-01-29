<?php

use Illuminate\Support\Facades\Route;
use Modules\HRManagement\Http\Controllers\GroupController;
use Modules\HRManagement\Http\Controllers\DepartmentController;
use Modules\HRManagement\Http\Controllers\DashboardStatController;
use Modules\HRManagement\Http\Controllers\HrDashboardStatController;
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

Route::prefix('v1/admin')
    ->middleware('auth:api')
    ->group(function () {

        Route::get('hr/stats', [HrDashboardStatController::class, 'getStats']);

        Route::post('groups/{group}/employees', [GroupController::class, 'addEmployeeToGroup']);

        // Gestion des employés dans les groupes
        //Route::post('groups/{group}/employees', [GroupController::class, 'addEmployeeToGroup']);
        //Route::delete('groups/{group}/employees', [GroupController::class, 'removeEmployeesFromGroup']);

        // Départements
        Route::apiResource('departments', DepartmentController::class);

        //marquer un employé comme responsable/
        Route::put('employees/{employee}/mark-as-responsible', [EmployeeController::class, 'markAsResponsible']);
        
        /*->middleware([
                'permission:view departments',
                'permission:create departments',
                'permission:edit departments',
                'permission:delete departments',
            ]);*/

        // Groupes
        Route::apiResource('groups', GroupController::class);

        Route::apiResource('employees', EmployeeController::class);

        Route::apiResource('groups', GroupController::class);



    });



// Route::prefix('v1/admin')->group(function () {

//     //addemployee to department
//     Route::post('/departments/{department}/employees', [DepartmentController::class, 'addEmployee']);

//     // Routes pour les employés
//     Route::get('/employees', [EmployeeController::class, 'index']);
//     Route::post('/employees', [EmployeeController::class, 'store']);
//     Route::get('/employees/{employee}', [EmployeeController::class, 'show']);
//     Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit']);
//     Route::put('/employees/{employee}', [EmployeeController::class, 'update']);
//     Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy']);

//     // Routes existantes pour departments et employees...
//     Route::apiResource('groups', GroupController::class);

//     // Gestion des employés dans les groupes
//     Route::post('/groups/{group}/employees', [GroupController::class, 'addEmployeeToGroup']);

//     Route::delete('/groups/{group}/employees/{employee}', [GroupController::class, 'removeEmployeeFromGroup'])->name('groups.remove-employee');

//     Route::delete('/groups/{group}/employees', [GroupController::class, 'removeEmployeesFromGroup'])->name('groups.remove-employees');
// });
