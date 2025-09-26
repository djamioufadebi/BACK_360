<?php

namespace Modules\ProductManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ProductManagement\Entities\StockRemoval;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\Supply;
use Modules\ProductManagement\Entities\SupplyDetail;
use Modules\ProductManagement\Http\Requests\Stock\StoreStockRemovalRequest;
use Modules\ProductManagement\Http\Requests\Stock\StoreSupplyRequest;
use Modules\ProductManagement\Http\Requests\Stock\StoreWarehousingRequest;
use Modules\ProductManagement\Repositories\Eloquent\ProductRepository;
use Modules\ProductManagement\Services\ProductService;
use Modules\ProductManagement\Services\StockRemovalService;
use Modules\ProductManagement\Services\SupplyService;
use Modules\ProductManagement\Transformers\StockRemovalResource;
use Modules\ProductManagement\Transformers\SupplyResource;

/**
 * @group Gestion des Stocks
 *
 * Ces points de terminaisons permettent de gérer les stocks.
 */
class StockController extends Controller
{
    public function __construct(
        protected SupplyService $supply_service,
        protected StockRemovalService $stock_removal_service,
        protected ProductRepository $product_repository,
        protected ProductService $product_service
    ) {}

    /**
     * Obtenir tous les approvisionnements
     *
     * Ce point de terminaison permet d'accéder à la liste des approvisionnements.
     *
     * @authenticated
     */
    public function getSupplies(Request $request)
    {
        $supplies = $this->supply_service->getSupplies($request);
        return successResponse('Liste des approvisionnements', SupplyResource::collection($supplies));
    }

    /**
     * Ajouter un approvisionnement
     *
     * Ce point de terminaison permet d'ajouter un approvisionnement.
     *
     * @authenticated
     */
    public function storeSupply(StoreSupplyRequest $request)
    {
        $supply = $this->supply_service->createSupply($request->validated());
        return createdResponse('Approvisionnement créé avec succès', new SupplyResource($supply));
    }

    /**
     * Obtenir le détail d'un approvisionnement
     *
     * Ce point de terminaison permet d'avoir le détail d'un approvisionnement.
     *
     * @authenticated
     *
     */
    public function showSupply(Supply $supply)
    {
        $supply->loadMissing(['store', 'supply_details', 'supply_details.product']);
        return successResponse('Détail d\'un approvisionnement', new SupplyResource($supply));
    }


    /**
     * Entreposer les quantités d'approvisionnement dans un magasin
     *
     * Ce point de terminaison permet de dispatcher dans un magasin, les quantités approvisionnées.
     *
     * @authenticated
     * 
     */
    public function dispatchQuantityInStore(Supply $supply, StoreWarehousingRequest $request)
    {
        $supply = $this->supply_service->addSupplyAllocation($supply, $request->validated());
        return successResponse('Entreposage terminé avec succès', new SupplyResource($supply));
    }

    /**
     * Annuler un approvisionnement
     *
     * Ce point de terminaison permet d'annuler un approvisionnement.
     *
     * @authenticated
     *
     */
    public function cancelSupply(Supply $supply)
    {
        $this->supply_service->cancelSupply($supply);
        return successResponse('Approvisionnement annulé avec succès');
    }


    /**
     * Changer le statut d'un approvisionnement
     *
     * Ce point de terminaison permet de changer le statut d'un approvisionnement.
     *
     * @authenticated
     *
     */
    public function setSupplyStatus(Supply $supply, Request $request)
    {
        $this->supply_service->setSupplyStatus($supply, $request);
        return successResponse('Statut changé avec succès');
    }

    /**
     * Supprimer une quantité entreposée dans un magasin
     *
     * Ce point de terminaison permet de supprimer une quantité entreposée dans un magasin.
     *
     * @authenticated
     *
     */
    public function destroySupplyAllocation(SupplyDetail $supply_detail, Store $store)
    {
        $this->supply_service->deleteSupplyAllocation($supply_detail, $store);
        return successResponse('Quantité entreposée supprimée avec succès');
    }

    /**
     * Obtenir toutes les sorties de stock
     *
     * Ce point de terminaison permet d'accéder à la liste des sorties de stock.
     *
     * @authenticated
     */
    public function getStockRemovals(Request $request)
    {
        $stock_removals = $this->stock_removal_service->getStockRemovals($request);
        return successResponse('Liste des sorties de stock', StockRemovalResource::collection($stock_removals));
    }

    /**
     * Ajouter une sortie de stock
     *
     * Ce point de terminaison permet d'ajouter une sortie de stock.
     *
     * @authenticated
     */
    public function storeStockRemoval(Store $store, StoreStockRemovalRequest $request)
    {
        $stock_removal = $this->stock_removal_service->createStockRemoval($store, $request->validated());
        return createdResponse('Sortie de stock créée avec succès', new StockRemovalResource($stock_removal));
    }

    /**
     * Obtenir le détail d'une sortie de stock
     *
     * Ce point de terminaison permet d'avoir le détail d'une sortie de stock.
     *
     * @authenticated
     *
     */
    public function showStockRemoval(StockRemoval $stock_removal)
    {
        $stock_removal->loadMissing(['store', 'receiver', 'stock_removal_details', 'stock_removal_details.product']);
        return successResponse('Détail', new StockRemovalResource($stock_removal));
    }


    /**
     * Annuler une sortie de stock
     *
     * Ce point de terminaison permet d'annuler une sortie de stock.
     *
     * @authenticated
     *
     */
    public function cancelStockRemoval(StockRemoval $stock_removal)
    {
        $this->stock_removal_service->cancelStockRemoval($stock_removal);
        return successResponse('Sortie de stock annulée avec succès');
    }
}
