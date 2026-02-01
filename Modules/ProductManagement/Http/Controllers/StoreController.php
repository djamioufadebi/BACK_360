<?php

namespace Modules\ProductManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\StockAdjustment;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Http\Requests\Stock\StoreStockAdjustmentRequest;
use Modules\ProductManagement\Http\Requests\Store\StoreStoreRequest;
use Modules\ProductManagement\Http\Requests\Store\UpdateStoreRequest;
use Modules\ProductManagement\Services\StoreService;
use Modules\ProductManagement\Transformers\ProductStoreResource;
use Modules\ProductManagement\Transformers\StockAdjustmentResource;
use Modules\ProductManagement\Transformers\StoreResource;
use Modules\ProductManagement\Transformers\SupplyAllocationResource;

/**
 * @group Gestion des Magasins
 *
 * Ces points de terminaisons permettent de gérer les magasins.
 */
class StoreController extends Controller
{
    public function __construct(protected StoreService $store_service) {}

    /**
     * Obtenir tous les magasins
     *
     * Ce point de terminaison permet d'accéder à la liste des magasins.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $stores = $this->store_service->getStores($request);
        return successResponse('Liste des magasins', StoreResource::collection($stores));
    }

    /**
     * Ajouter un magasin
     *
     * Ce point de terminaison permet d'ajouter un magasin.
     *
     * @authenticated
     */
    public function store(StoreStoreRequest $request)
    {
        $store = $this->store_service->createStore($request->validated());
        return createdResponse('Magasin créé avec succès', new StoreResource($store));
    }

    /**
     * Obtenir le détail d'un magasin
     *
     * Ce point de terminaison permet d'avoir le détail d'un magasin.
     *
     * @authenticated
     *
     */
    public function show(Store $store)
    {
        $store = $this->store_service->getStoreById($store->id);

        $store->loadMissing('products', 'assignedEmployees');
        return successResponse('Détail', new StoreResource($store));
    }

    /**
     * Obtenir la mise à jour d'un magasin
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'un magasin.
     *
     * @authenticated
     *
     */
    public function update(UpdateStoreRequest $request, Store $store)
    {
        $store = $this->store_service->updateStore($store, $request->validated());
        return successResponse('Magasin mis à jour avec succès', new StoreResource($store));
    }

    /**
     * Obtenir la suppression d'un magasin
     *
     * Ce point de terminaison permet de supprimer un magasin.
     *
     * @authenticated
     * 
     * @param  mixed $uuid
     * @return void
     */
    public function destroy(Store $store)
    {
        $this->store_service->deleteStore($store);
        return successResponse('Magasin supprimé avec succès');
    }

    /**
     * Obtenir les produits disponibles dans un magasin
     *
     * Ce point de terminaison permet de récupérer les produits d'un magasin.
     *
     * @authenticated
     * 
     */
    public function getProductsAvailableInStore($store_uuid, Request $request)
    {
        $products = $this->store_service->getProductsAvailableInStore($store_uuid, $request->all());
        // Utilise ProductStoreResource pour chaque produit pour inclure le stock
        return successResponse('Magasin et articles disponibles', ProductStoreResource::collection($products));
    }

    /**
     * Obtenir la liste des entrées en stocks effectives d'un magasin
     *
     * Ce point de terminaison permet de la liste des entrées en stock d'un magasin.
     *
     * @authenticated
     * 
     */
    public function getSupplyAllocationsByStore(Store $store)
    {
        $supply_allocations = $this->store_service->getSupplyAllocationsByStore($store->uuid);
        return successResponse('Liste des entrées en stock d\'un magasin', SupplyAllocationResource::collection($supply_allocations));
    }

    /**
     * Réajuster le stock d'un magasin
     *
     * Ce point de terminaison permet de réajuster le stock d'un magasin.
     * Les motifs d'ajustement possibles sont :
     *
     * - **stock_returned** (Stock retourné) : Augmentation (+)
     * - **stock_found** (Stock retrouvé) : Augmentation (+)
     * - **stock_spoiled** (Stock avarié) : Diminution (-)
     * - **stock_damaged** (Stock endommagé) : Diminution (-)
     * - **stock_lost** (Stock égaré) : Diminution (-)
     * - **stock_used_by_company** (Stock utilisé par l'entreprise) : Diminution (-)
     * - **stock_reset** (Réinitialisation de stock) : Valeur absolue (reset)
     *
     *
     * @authenticated
     */
    public function adjustStock(Store $store, StoreStockAdjustmentRequest $request)
    {
        $stock_adjust = $this->store_service->adjustStock($store, $request->validated());
        return createdResponse('Stock réajusté avec succès', new StockAdjustmentResource($stock_adjust));
    }

    /**
     * Obtenir la liste des ajustements de stock d'un magasin
     *
     * Ce point de terminaison permet de la liste des ajustements de stock d'un magasin.
     *
     * @authenticated
     * 
     */
    public function getAdjustStockByStore(Store $store)
    {
        $stock_adjustments = $this->store_service->getAdjustStockByStore($store);
        return successResponse('Liste des ajustements de stock d\'un magasin', StockAdjustmentResource::collection($stock_adjustments));
    }

    /**
     * Annuler un ajustement de stock
     *
     * Ce point de terminaison permet d'annuler un ajustement de stock.
     *
     * @authenticated
     *
     */
    public function cancelStockAdjustment(Store $store, StockAdjustment $stock_adjustment)
    {
        $this->store_service->cancelStockAdjustment($store, $stock_adjustment);
        return successResponse('Ajustement de stock supprimé avec succès');
    }
}
