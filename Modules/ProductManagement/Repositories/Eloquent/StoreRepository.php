<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Entities\ProductStore;
use Modules\ProductManagement\Entities\StockAdjustment;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\SupplyAllocation;
use Modules\ProductManagement\Repositories\Contracts\StoreRepositoryInterface;
use Modules\ProductManagement\Transformers\StoreResource;
use Modules\ProductManagement\Transformers\SupplyAllocationResource;

class StoreRepository implements StoreRepositoryInterface
{
    public function getAllStores(Request $request): AnonymousResourceCollection
    {
        $query = Store::query();
        $query->with('products');
        $stores = customMultipleResearch($query, $request->all(), ['name', 'address', 'phone']);
        return StoreResource::collection($stores);
    }

    public function getStoreByUuid($uuid): Store
    {
        return Store::where('uuid', $uuid)->first();
    }

    public function getStoreById($id): Store
    {
        return Store::find($id);
    }

    public function create($data): Store
    {
        return Store::create($data);
    }

    public function update($store, $data): Store
    {
        $store->update($data);
        return $store;
    }

    public function delete($store): bool
    {
        return $store->delete();
    }

    public function getProductsInStore($store_uuid, $params = [])
    {
        $store = $this->getStoreByUuid($store_uuid);
        // Charger les produits avec les informations de pivot
        $data = ProductStore::with('product', 'store')->where('store_id', $store->id)->get();

        return $data;
    }

     public function getSupplyAllocationsByStore(Store $store)
    {
        $query = SupplyAllocation::query();
        $supply_allocations = $query->with(['store', 'supply_detail', 'supply_detail.supply', 'supply_detail.product'])->where('store_id', $store->id)->get();
        return SupplyAllocationResource::collection($supply_allocations);
    }

    public function createStockAdjustment($data): StockAdjustment
    {
        return StockAdjustment::create($data);
    }

    public function getStockAdjustmentByStore(Store $store)
    {
        $query = $store->stockAdjustments();
        $stock_ajustments = customMultipleResearch($query, [''], ['']);

        return $stock_ajustments;
    }
}
