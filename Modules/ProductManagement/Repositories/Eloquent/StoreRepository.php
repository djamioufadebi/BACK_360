<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\BusinessRuleException;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\ProductStore;
use Modules\ProductManagement\Entities\StockAdjustment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ProductManagement\Entities\SupplyAllocation;
use Modules\ProductManagement\Transformers\StoreResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Transformers\SupplyAllocationResource;
use Modules\ProductManagement\Repositories\Contracts\StoreRepositoryInterface;

class StoreRepository implements StoreRepositoryInterface
{
    use DynamicQueryTrait;
    public function getAllStores(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $employee = getConnectedEmployee();
        $employeeId = $employee->id;
        $query = Store::query()->with('products', 'assignedEmployees');

        //Celui qui a la permission "view_all_stores" verra tous les magasin dans la liste, sinon il voit uniquement ceux auxquels il est assigné
        $canViewAllStores = $user->hasPermissionTo('view_all_stores');
        if (!$canViewAllStores) {
            $query->whereHas('assignedEmployees', function ($q) use ($employeeId) {
                $q->where('employee_id', $employeeId);
            });
        }
        

        $searchFields = ['name', 'address', 'phone'];
        $query = $this->applyDynamicSearch($query, $request, $searchFields);
        $query = $this->applyDynamicPagination($query, $request);
        return StoreResource::collection($query);
    }

    public function getStoreByUuid($uuid): Store
    {
            $user = auth()->user();
            $employee = getConnectedEmployee(); 
            $employeeId = $employee->id;

            $store = Store::with(['products', 'assignedEmployees'])->where('uuid', $uuid)->first();

            if (!$store) {
                throw new ModelNotFoundException('Magasin non trouvé');
            }
            
            $canViewAllStores = $user->hasPermissionTo('view_all_stores');

            $isAssignedToStore = $store->assignedEmployees()->where('employee_id', $employeeId)->exists();

            if ($canViewAllStores) {
                return $store;
            }
            elseif ($isAssignedToStore) {
                return $store;
            }
            else {
                throw new BusinessRuleException('Vous n\'avez pas les droits pour accéder à ce magasin');
            }
    }


    public function getStoreById($id): Store
    {
            $user = auth()->user();
            $employee = getConnectedEmployee(); 
            $employeeId = $employee->id;

            $store = Store::with(['products', 'assignedEmployees'])->find($id);

            if (!$store) {
                throw new ModelNotFoundException('Magasin non trouvé');
            }
            
            $canViewAllStores = $user->hasPermissionTo('view_all_stores');

            $isAssignedToStore = $store->assignedEmployees()->where('employee_id', $employeeId)->exists();

            if ($canViewAllStores) {
                return $store;
            }
            elseif ($isAssignedToStore) {
                return $store;
            }
            else {
                throw new BusinessRuleException('Vous n\'avez pas les droits pour accéder à ce magasin');
            }
    }

    // public function getStoreByUuid($uuid): Store
    // {
    //     return Store::where('uuid', $uuid)->first();
    // }

    // public function getStoreById($id): Store
    // {
    //     return Store::where('id', $id)->first();
    // }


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
        $store->assignedEmployees()->detach();
        $store->delete();
        // return $store->delete();
        return true;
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
