<?php

use Illuminate\Support\Facades\Route;
use Modules\ProductManagement\Http\Controllers\CategoryController;
use Modules\ProductManagement\Http\Controllers\CategoryProcessingStepController;
use Modules\ProductManagement\Http\Controllers\DashboardController;
use Modules\ProductManagement\Http\Controllers\ProductController;
use Modules\ProductManagement\Http\Controllers\Public\PublicCategoryController;
use Modules\ProductManagement\Http\Controllers\Public\PublicProductController;
use Modules\ProductManagement\Http\Controllers\Public\PublicTagController;
use Modules\ProductManagement\Http\Controllers\StockController;
use Modules\ProductManagement\Http\Controllers\StoreController;
use Modules\ProductManagement\Http\Controllers\SupplyRequestController;
use Modules\ProductManagement\Http\Controllers\TagController;
use Modules\ProductManagement\Http\Controllers\UnitManagementController;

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

    // Statistiques des produits
    Route::get('products/stats', [DashboardController::class, 'getDashboardStats']);

    // Catégories
    Route::apiResource('categories', CategoryController::class)
      ->middleware([
        'permission:view categories',
        'permission:create categories',
        'permission:edit categories',
        'permission:delete categories',
      ]);


    // Routes pour la gestion des étapes de traitement d'une catégorie
    Route::prefix('categories/{category}/processing-steps')->group(function () {
      // Liste toutes les étapes pour une catégorie
      Route::get('/', [CategoryProcessingStepController::class, 'index']);
      // Récupère une étape spécifique
      Route::get('/{step_uuid}', [CategoryProcessingStepController::class, 'show']);
      // Ajoute une nouvelle étape
      Route::post('/', [CategoryProcessingStepController::class, 'store']);
      // Met à jour une étape existante
      Route::put('/{step_uuid}', [CategoryProcessingStepController::class, 'update']);
      Route::patch('/{step_uuid}', [CategoryProcessingStepController::class, 'update']); // Pour des mises à jour partielles
      // Supprime une étape
      Route::delete('/{step_uuid}', [CategoryProcessingStepController::class, 'destroy']);
      // Route pour le réordonnancement des étapes
      Route::post('/reorder', [CategoryProcessingStepController::class, 'reorder']);
    });


    Route::get('categories-search', [CategoryController::class, 'search'])
      ->middleware('permission:view categories');

    // Produits 
    Route::apiResource('products', ProductController::class)
      ->middleware([
        'permission:view products',
        'permission:create products',
        'permission:edit products',
        'permission:delete products',
      ]);

    Route::get('products-search', [ProductController::class, 'search'])
      ->middleware('permission:view products');


    Route::get('units-management', [UnitManagementController::class, 'unitsManagement']);

    Route::get('locations', [ProductController::class, 'locations']);

    // Étiquettes (Tags) 
    Route::apiResource('tags', TagController::class)
      ->only(['index', 'store', 'update', 'destroy'])
      ->middleware([
        'permission:view tags',
        'permission:create tags',
        'permission:edit tags',
        'permission:delete tags',
      ]);

    // Magasins (Stores)
    Route::apiResource('stores', StoreController::class)
      ->middleware([
        'permission:view stores',
        'permission:create stores',
        'permission:edit stores',
        'permission:delete stores',
      ]);


    // Demandes d'approvisionnement
    Route::apiResource('supply-requests', SupplyRequestController::class)
      ->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::put('supply-requests/{supply_request}/status', [SupplyRequestController::class, 'setSupplyRequestStatus']);


    // Récupération de tous les produits d'un magasin spécifique (avec leur stock)
    Route::get('stores/{store}/products', [StoreController::class, 'getProductsAvailableInStore'])
      ->middleware('permission:view stores');

    // Récupération de tous les produits d'un magasin spécifique (avec leur stock)
    Route::post('stores/{store}/stock-adjustment', [StoreController::class, 'adjustStock']);

    Route::get('stores/{store}/stock-adjustment', [StoreController::class, 'getAdjustStockByStore']);

    Route::delete('stores/{store}/stock-adjustments/{stock_adjustment}', [StoreController::class, 'cancelStockAdjustment']);

    // Gestion des stocks (Supplies & Stock Removals) 
    Route::controller(StockController::class)->group(function () {
      // Supplies (Approvisionnements)
      Route::get('supplies', 'getSupplies')->middleware('permission:view stores');
      Route::post('supplies', 'storeSupply')->middleware('permission:create stores');
      Route::get('supplies/{supply}', 'showSupply')->middleware('permission:view stores');
      Route::post('supplies/{supply}/cancel', 'cancelSupply')->middleware('permission:edit stores');
      Route::post('supplies/{supply}/dispatch-in-store', 'dispatchQuantityInStore')->middleware('permission:edit stores');
      Route::put('supplies/{supply}/status', 'setSupplyStatus')->middleware('permission:edit stores');

      // Stock Removals (Sorties de stock)
      Route::get('stock-removals', 'getStockRemovals')->middleware('permission:view stores');
      Route::post('stores/{store}/stock-removals', 'storeStockRemoval')->middleware('permission:create stores');
      Route::get('stock-removals/{stock_removal}', 'showStockRemoval')->middleware('permission:view stores');
      Route::post('stock-removals/{stock_removal}/cancel', 'cancelStockRemoval')->middleware('permission:edit stores');
    });

    // Liste des entrées en stock
    Route::get('stores/{store}/supplies/allocations', [StoreController::class, 'getSupplyAllocationsByStore'])->middleware(['permission:view stores']);

    // Supprimer une quantité entreposée dans un magasin (action très spécifique)
    Route::delete('supplies/details/{supply_detail}/stores/{store}', [StockController::class, 'destroySupplyAllocation'])
      ->middleware('permission:edit stores');
  });



Route::prefix('v1/public')->group(function () {

  Route::get('menu-categories', [PublicCategoryController::class, 'getMenuCategories']);

  // Catégories publiques 
  Route::get('categories/{category:slug}', [PublicCategoryController::class, 'show']);
  Route::get('categories', [PublicCategoryController::class, 'index']);
  Route::get('catalog', [PublicCategoryController::class, 'catalog']);
  Route::get('categories-search', [PublicCategoryController::class, 'search']);

  // Produits publics

  Route::get('products/{product:slug}', [PublicProductController::class, 'show']);
  Route::get('products', [PublicProductController::class, 'index']);

  Route::get('products-search', [PublicProductController::class, 'search']);

  Route::get('product/customization-continue/{token}', [PublicProductController::class, 'resumeCustomization']);

  // Étiquettes publiques (Tags)
  Route::apiResource('tags', PublicTagController::class)
    ->only(['index']);
});
