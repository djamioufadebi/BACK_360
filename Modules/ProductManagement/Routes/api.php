<?php

use Illuminate\Support\Facades\Route;
use Modules\ProductManagement\Http\Controllers\TagController;
use Modules\ProductManagement\Http\Controllers\StockController;
use Modules\ProductManagement\Http\Controllers\StoreController;
use Modules\ProductManagement\Http\Controllers\ProductController;
use Modules\ProductManagement\Http\Controllers\CategoryController;
use Modules\ProductManagement\Http\Controllers\DashboardController;
use Modules\ProductManagement\Http\Controllers\InventoryController;
use Modules\ProductManagement\Http\Controllers\InventoryLineController;
use Modules\ProductManagement\Http\Controllers\SupplyRequestController;
use Modules\ProductManagement\Http\Controllers\UnitManagementController;
use Modules\ProductManagement\Http\Controllers\ProductDashboardController;
use Modules\ProductManagement\Http\Controllers\StockExitRequestController;
use Modules\ProductManagement\Http\Controllers\CategoryProcessingStepController;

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
        Route::get('products/stats', [ProductDashboardController::class, 'getDashboardStats']);
        //  ->middleware([
        //   'permission:view categories',
        //   'permission:create categories',
        //   'permission:edit categories',
        //   'permission:delete categories',
        // ])

        Route::apiResource('inventories', InventoryController::class);

        Route::prefix('inventories/{inventory}')->group(function () {
            Route::post('start', [InventoryController::class, 'start']);        
            Route::post('complete', [InventoryController::class, 'complete']);  
            Route::post('validate', [InventoryController::class, 'validate']);  
            Route::post('cancel', [InventoryController::class, 'cancel']);

            Route::apiResource('lines', InventoryLineController::class);
        });

        // Catégories
        Route::apiResource('categories', CategoryController::class);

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

            // NOUVELLES ROUTES
            Route::get('export-template', [CategoryController::class, 'exportTemplate']);
            // la route : api/v1/admin/categories/{category}/processing-steps/import-products
            Route::post('import-products', [CategoryController::class, 'importProducts']);
        });

        Route::get('categories-search', [CategoryController::class, 'search']);

        // Produits
        Route::apiResource('products', ProductController::class);
        //  ->middleware([
        //   'permission:view products',
        //   'permission:create products',
        //   'permission:edit products',
        //   'permission:delete products',
        // ]);

        Route::get('products-search', [ProductController::class, 'search']);
        // ->middleware('permission:view products');

        // DES DEMANDES DE SORTIE STOCK (SORTIE DE MATÉRIEL / PRODUIT)
        Route::apiResource('stock-exit-requests', StockExitRequestController::class);

        Route::get('units-management', [UnitManagementController::class, 'unitsManagement']);

        Route::get('locations', [ProductController::class, 'locations']);

        // Étiquettes (Tags)
        Route::apiResource('tags', TagController::class)
            ->only(['index', 'store', 'update', 'destroy']);
        // ->middleware([
        //   'permission:view tags',
        //   'permission:create tags',
        //   'permission:edit tags',
        //   'permission:delete tags',
        // ]);

        // Magasins (Stores)
        Route::apiResource('stores', StoreController::class);
        // ->middleware([
        //   'permission:view stores',
        //   'permission:create stores',
        //   'permission:edit stores',
        //   'permission:delete stores',
        // ]);

        // Demandes d'approvisionnement
        Route::apiResource('supply-requests', SupplyRequestController::class)
            ->only(['index', 'store', 'show', 'update', 'destroy']);
        Route::put('supply-requests/{supply_request}/status', [SupplyRequestController::class, 'setSupplyRequestStatus']);

        // Récupération de tous les produits d'un magasin spécifique (avec leur stock)
        Route::get('stores/{store}/products', [StoreController::class, 'getProductsAvailableInStore']);
        // ->middleware('permission:view stores');

        // Récupération de tous les produits d'un magasin spécifique (avec leur stock)
        Route::post('stores/{store}/stock-adjustment', [StoreController::class, 'adjustStock']);

        Route::get('stores/{store}/stock-adjustment', [StoreController::class, 'getAdjustStockByStore']);

        Route::delete('stores/{store}/stock-adjustments/{stock_adjustment}', [StoreController::class, 'cancelStockAdjustment']);

        // Gestion des stocks (Supplies & Stock Removals)
        Route::controller(StockController::class)->group(function () {
            // Supplies (Approvisionnements)
            Route::get('supplies', 'getSupplies');
            Route::post('supplies', 'storeSupply');
            Route::get('supplies/{supply}', 'showSupply');
            Route::post('supplies/{supply}/cancel', 'cancelSupply');
            Route::post('supplies/{supply}/dispatch-in-store', 'dispatchQuantityInStore');
            Route::put('supplies/{supply}/status', 'setSupplyStatus');

            // Stock Removals (Sorties de stock)
            Route::get('stock-removals', 'getStockRemovals');
            Route::post('stores/{store}/stock-removals', 'storeStockRemoval');
            Route::get('stock-removals/{stock_removal}', 'showStockRemoval');
            Route::post('stock-removals/{stock_removal}/cancel', 'cancelStockRemoval');
        });

        // Endpoint de la liste des demandes en attentes 
        Route::get('stock-exit-requests/pending/list', [StockExitRequestController::class, 'getPendingStockExitRequests']);

        // Endpoint de la liste des demandes en validation 
        Route::get('stock-exit-requests/in-validation/list', [StockExitRequestController::class, 'getInValidationStockExitRequests']);

        // // modifier le statut d'une demande de sortie de stock
        // Route::put('stock-exit-requests/{stock_exit_request}/status', [StockExitRequestController::class, 'setStockExitRequestStatus']);
        // valider une demande de sortie de stock
        Route::put('stock-exit-requests/{stock_exit_request}/validate', [StockExitRequestController::class, 'validateStockExitRequest']);
        // Route::put('stock-exit-requests/{stock_exit_request}/reject', [StockExitRequestController::class, 'rejectStockExitRequest']);

        // Liste des entrées en stock
        Route::get('stores/{store}/supplies/allocations', [StoreController::class, 'getSupplyAllocationsByStore']);

        // Supprimer une quantité entreposée dans un magasin (action très spécifique)
        Route::delete('supplies/details/{supply_detail}/stores/{store}', [StockController::class, 'destroySupplyAllocation']);
    });
