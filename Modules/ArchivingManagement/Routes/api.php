<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\ArchivingManagement\Http\Controllers\FileController;
use Modules\ArchivingManagement\Http\Controllers\FolderController;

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
 // Folders
 Route::apiResource('/folders', FolderController::class);

  // Endpoint spécifique pour uploader un ou plusieurs fichiers DANS un dossier
  Route::post('folders/{folder}/upload-files', [FileController::class, 'uploadFiles']);

  // C'est le seul endpoint d'upload dont vous avez besoin.
  Route::post('folders/{folder}/upload-structure', [FileController::class, 'uploadStructure']);

 // Files
 Route::apiResource('/files', FileController::class);

});