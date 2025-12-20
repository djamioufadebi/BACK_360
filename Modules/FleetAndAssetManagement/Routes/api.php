<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\FleetAndAssetManagement\Http\Controllers\SiteController;
use Modules\FleetAndAssetManagement\Http\Controllers\AnomalyController;
use Modules\FleetAndAssetManagement\Http\Controllers\EquipmentController;
use Modules\FleetAndAssetManagement\Http\Controllers\SparePartController;
use Modules\FleetAndAssetManagement\Http\Controllers\FuelRefillController;
use Modules\FleetAndAssetManagement\Http\Controllers\LogbookEntryController;
use Modules\FleetAndAssetManagement\Http\Controllers\EquipmentTypeController;
use Modules\FleetAndAssetManagement\Http\Controllers\EquipmentEntryController;
use Modules\FleetAndAssetManagement\Http\Controllers\MaintenanceJobController;
use Modules\FleetAndAssetManagement\Http\Controllers\MaintenancePlanController;
use Modules\FleetAndAssetManagement\Http\Controllers\EquipmentDocumentController;
use Modules\FleetAndAssetManagement\Http\Controllers\EquipmentMovementController;
use Modules\FleetAndAssetManagement\Http\Controllers\EquipmentEntryLineController;
use Modules\FleetAndAssetManagement\Http\Controllers\PropertiesCategoryController;
use Modules\FleetAndAssetManagement\Http\Controllers\EquipmentAssignmentController;
use Modules\FleetAndAssetManagement\Http\Controllers\MaintenanceJobSparePartController;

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
    //sites
    Route::apiResource('sites', SiteController::class); 
    Route::apiResource('properties-categories', PropertiesCategoryController::class); 
    //les équipements
    Route::apiResource('equipments', EquipmentController::class); 
    //les types d'équipements
    Route::apiResource('equipment-types', EquipmentTypeController::class);
    
    Route::apiResource('logbooks', LogbookEntryController::class);
    Route::apiResource('anomalies', AnomalyController::class);
    Route::apiResource('maintenance-plans', MaintenancePlanController::class);
    Route::apiResource('maintenance-jobs', MaintenanceJobController::class);
    Route::apiResource('spare-parts', SparePartController::class);

    //FuelRefill routes
    Route::apiResource('fuel-refills', FuelRefillController::class);

    //EquipmentDocuments routes
    Route::apiResource('equipment-docs', EquipmentDocumentController::class);

    //maintenance-job/{maintenance_job}/maintenance-job-spare-parts({maintenance_job_spare_part})
    Route::apiResource('maintenance-job/{maintenance_job}/maintenance-job-spare-parts', MaintenanceJobSparePartController::class);

    // equipment movements
    Route::apiResource('equipment-movements', EquipmentMovementController::class);
    Route::apiResource('equipment-assignments', EquipmentAssignmentController::class);

    Route::apiResource('equipment-entries', EquipmentEntryController::class);
    Route::apiResource('equipment-entries-lines', EquipmentEntryLineController::class);

    Route::post('equipment-entries/{entry}/validate', [EquipmentEntryController::class, 'validate']);
    Route::post('equipment-entries/{entry}/reject', [EquipmentEntryController::class, 'reject']);

    // custom action to return equipment
    Route::post('equipment-assignments/{equipmentAssignment}/return', [EquipmentAssignmentController::class,'return']);
    // routes spécifiques

    //inventory : /equipments/inventory
    Route::put('sites/{site}/activate',       [SiteController::class,'activate']);
    Route::get('equipments/inventory', [EquipmentController::class, 'inventory']);

    // Option : route spécifique pour activer un plan de maintenance
    Route::put('maintenance-plans/{maintenance_plan}/activate', [MaintenancePlanController::class, 'activate']);

    // Option : route spécifique pour calculer la prochaine date de maintenance
    Route::post('maintenance-plans/calculate-next', [MaintenancePlanController::class, 'calculateNextMaintenanceBeforeSave']);

    Route::put('equipment-types/{equipment_type}/activate',       [EquipmentTypeController::class,'activate']);
    Route::post('equipment/{equipment}/assign', [EquipmentController::class,'assign']); 
    Route::post('equipment/{equipment}/move', [EquipmentController::class,'move']); 
});