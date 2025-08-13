<?php

use Illuminate\Support\Facades\Route;
use Modules\AccessManagement\Http\Controllers\AuthController;
use Modules\AccessManagement\Http\Controllers\PermissionController;
use Modules\AccessManagement\Http\Controllers\RoleController;
use Modules\AccessManagement\Http\Controllers\UserController;
use Modules\AccessManagement\Http\Controllers\VerificationController;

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

// 10 requests max per minute
Route::middleware(['throttle:10,1'])->post('login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
});

// Demande de réinitialisation du mot de passe auprès de l'admin
Route::post('forgot-password', [UserController::class, 'forgotPassword']);

// Définition d'un mot de passe personnel
Route::post('change-password', [UserController::class, 'changePassword']);

    // Récupération du profil d'un utilisateur
    Route::get('v1/users/me', [UserController::class, 'me']);

Route::prefix('v1/admin')->middleware('auth:api')->group(function () {

    // Récupération du profil d'un utilisateur /
    Route::get('/users/me', [UserController::class, 'me']);

    // Récupération du détail d'un utilisateur
    Route::get('users/{user}', [UserController::class, 'show'])->middleware(['permission:view users']);

    // Mise à jour d'un utilisateur
    Route::put('users/{user}', [UserController::class, 'update'])->middleware(['permission:edit users']);

    // Suppresion d'un utilisateur
    Route::delete('users/{user}', [UserController::class, 'destroy'])->middleware(['permission:delete users']);

    // Récupération du détail d'un rôle
    Route::get('roles/{id}', [RoleController::class, 'show'])->middleware(['permission:view roles']);

    //Mise à jour d'un rôle
    Route::put('roles/{id}', [RoleController::class, 'update'])->middleware(['permission:edit roles']);

    // Suppresion d'un rôle
    Route::delete('roles/{id}', [RoleController::class, 'destroy'])->middleware(['permission:delete roles']);

    // Récupération du détail d'une permissions
    Route::get('permissions/{id}', [PermissionController::class, 'show'])->middleware(['permission:view permissions']);

    //Mise à jour d'une permission
    Route::put('permissions/{id}', [PermissionController::class, 'update'])->middleware(['permission:edit permissions']);

    // // Suppresion d'une permission
    Route::delete('permissions/{id}', [PermissionController::class, 'destroy'])->middleware(['permission:delete permissions']);

    // Récupération de la liste des utilisateurs
    Route::get('users', [UserController::class, 'index'])->middleware(['permission:view users']);

    // Création d'un utilisateur
    Route::post('users', [UserController::class, 'store'])->middleware(['permission:create users']);

    //Réinitialisation d'un mot de passe
    Route::post('reset-password', [UserController::class, 'resetUserPassword']);

    // Récupération du liste des rôle
    Route::get('roles', [RoleController::class, 'index'])->middleware(['permission:view roles']);

    // Création d'un rôle
    Route::post('roles', [RoleController::class, 'store'])->middleware(['permission:create roles']);

    // Récupération du liste des permissions
    Route::get('permissions', [PermissionController::class, 'index'])->middleware(['permission:view permissions']);

    // Création d'une permission
    Route::post('permissions', [PermissionController::class, 'store'])->middleware(['permission:create permissions']);
});


Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
    // Nom de la route crucial pour createUrlUsing()
    ->name('verification.verify');

// Renvoi l'email de vérification
Route::post('email/resend', [VerificationController::class, 'resend'])
    ->middleware('auth:api') // L'utilisateur doit être authentifié pour demander un nouvel email
    ->name('verification.resend');
