<?php

namespace Modules\ProductManagement\Services;

use App\Exceptions\BusinessRuleException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Modules\ProductManagement\Entities\ProductStore;
use Modules\ProductManagement\Entities\StockAdjustment;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Enums\StockAdjustmentReasons;
use Modules\ProductManagement\Repositories\Eloquent\StoreRepository;

class StoreService
{
    public function __construct(protected StoreRepository $store_repository) {}

    public function getStores(Request $request): AnonymousResourceCollection
    {
        return $this->store_repository->getAllStores($request);
    }

    public function getStoreByUuid($uuid): Store
    {
        $store = $this->store_repository->getStoreByUuid($uuid);
        if (! $store) {
            throw new ModelNotFoundException('Magasin non trouvé.');
        }
        return $store;
    }

    public function getStoreById($id): Store
    {
        $store = $this->store_repository->getStoreById($id);

        return $store;
    }

    public function createStore($data): Store
    {
        return DB::transaction(function () use ($data) {
            $store = $this->store_repository->create($data);
            if (isset($data['employee_id']) && ! empty($data['employee_id'])) {
                $store->assignedEmployees()->sync($data['employee_id']);
            }
            return $store;
        });
    }

    public function updateStore($store, $data): Store
    {
        return DB::transaction(function () use ($store, $data) {
            $store = $this->store_repository->update($store, $data);
            if (isset($data['employee_id']) && ! empty($data['employee_id'])) {
                $store->assignedEmployees()->sync($data['employee_id']);
            }
            return $store;
        });
    }

    public function deleteStore($store): bool
    {
        if ($store) {
            // Vérifier s'il y a des produits associés au magasin
            $products = $this->store_repository->getProductsInStore($store->uuid);
            if (count($products) > 0) {
                throw new BusinessRuleException('Impossible de supprimer ce magasin. Des articles y sont associés.');
            }
        }
        return $this->store_repository->delete($store);
    }

    public function getProductsAvailableInStore($store_uuid, $params)
    {
        return $this->store_repository->getProductsInStore($store_uuid, $params);
    }

    public function getSupplyAllocationsByStore($store_uuid)
    {
        $store = $this->getStoreByUuid($store_uuid);
        return $this->store_repository->getSupplyAllocationsByStore($store);
    }

    public function adjustStock(Store $store, $data): StockAdjustment
    {
        $next_order_id = getNextModelID(StockAdjustment::class);

        return DB::transaction(function () use ($store, $data, $next_order_id) {
            $is_increase = StockAdjustmentReasons::isIncrease($data['reason']);
            $is_reset = StockAdjustmentReasons::isReset($data['reason']);

            $adjustment = $this->store_repository->createStockAdjustment([
                'reference' => generateRegistration('AJST', $next_order_id),
                'adjustment_date' => date('Y-m-d'),
                'observations' => $data['observations'],
                'reason' => $data['reason'],
                'data' => $data['products'],
                'store_id' => $store->id
            ]);

            foreach ($data['products'] as $product) {
                $product_store = ProductStore::where('product_id', $product['product_id'])
                    ->where('store_id', $store->id)
                    ->first();
                if(!$product_store){
                    throw new ModelNotFoundException("Stock non trouvé");
                }

                if ($is_increase) {
                    $product_store->increment('stock', $product['quantity']);
                } elseif ($is_reset) {
                    // Pour une réinitialisation, on met le stock à la nouvelle valeur
                    $product_store->stock = $product['new_quantity'];
                    $product_store->save();
                } else {
                    // C'est une diminution, on s'assure que le stock est suffisant
                    if ($product_store->stock < $product['quantity']) {
                        throw new BusinessRuleException(
                            'Impossible de diminuer le stock. Le stock disponible est inférieur à la quantité à retirer.'
                        );
                    }
                    $product_store->decrement('stock', $product['quantity']);
                }
            }

            return $adjustment;
        });
    }

    public function getAdjustStockByStore($store)
    {
        return $this->store_repository->getStockAdjustmentByStore($store);
    }

    public function cancelStockAdjustment(Store $store, StockAdjustment $stock_adjustment): bool
    {
        // On s'assure que l'ajustement appartient bien au magasin
        if ($stock_adjustment->store_id !== $store->id) {
            throw new BusinessRuleException("L'ajustement de stock n'appartient pas à ce magasin.");
        }

        if (StockAdjustmentReasons::isReset($stock_adjustment->reason)) {
            throw new BusinessRuleException("Il n'est pas possible de supprimer un ajustement de stock de type 'réinitialisation'.");
        }

        DB::transaction(function () use ($stock_adjustment) {
            $is_increase = StockAdjustmentReasons::isIncrease($stock_adjustment->reason);

            // On parcourt les produits de l'ajustement pour inverser le stock
            foreach ($stock_adjustment->data as $product_data) {
                $product_store = ProductStore::where('product_id', $product_data['product_id'])
                    ->where('store_id', $stock_adjustment->store_id)
                    ->first();

                // Si l'entrée de stock existe, on l'ajuste
                if ($product_store) {
                    if ($is_increase) {
                        // L'ajustement original était une augmentation, on le supprime en diminuant le stock
                        $product_store->decrement('stock', $product_data['quantity']);
                    } else {
                        // L'ajustement original était une diminution, on le supprime en augmentant le stock
                        $product_store->increment('stock', $product_data['quantity']);
                    }
                }
            }
            // Enfin, on supprime l'ajustement de stock
            $stock_adjustment->delete();
        });
        return true;
    }
}

