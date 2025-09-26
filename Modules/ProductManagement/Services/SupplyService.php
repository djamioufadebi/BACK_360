<?php

namespace Modules\ProductManagement\Services;

use App\Exceptions\BusinessRuleException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Modules\ProductManagement\Entities\ProductStore;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\Supply;
use Modules\ProductManagement\Entities\SupplyAllocation;
use Modules\ProductManagement\Entities\SupplyDetail;
use Modules\ProductManagement\Repositories\Eloquent\SupplyRepository;

class SupplyService
{
    protected $supply_repository;

    public function __construct(SupplyRepository $supply_repository)
    {
        $this->supply_repository = $supply_repository;
    }

    public function getSupplies(Request $request): AnonymousResourceCollection
    {
        return $this->supply_repository->getSupplies($request);
    }

    public function getSupplyByUuid($uuid): Supply
    {
        return $this->supply_repository->getSupplyByUuid($uuid);
    }

    public function createSupply($data): Supply
    {
        $next_order_id = getNextModelID(Supply::class);

        return DB::transaction(function () use ($data, $next_order_id) {
            $supply = $this->supply_repository->create([
                'reference' => generateRegistration('AP', $next_order_id),
                'supply_date' => date('Y-m-d'),
                'status' => 'PENDING',
                'supplier' => $data['supplier'],
            ]);


            foreach ($data['products'] as $product) {
                $product_id = $product['product_id'] ?? null;
                $quantity = $product['quantity'] ?? null;
                $unit_price = (int) $product['unit_price'] ?? null;

                $supply->supply_details()->create([
                    'product_id' => $product_id,
                    'quantity' => $quantity,
                    'unit_price' => $unit_price,
                    'sub_total' => $quantity * $unit_price
                ]);
            }

            $supply->save();

            return $supply;
        });
    }


    /**
     * Annuler un approvisionnement
     *
     * @param  mixed $supply_uuid
     * @return bool
     */
    public function cancelSupply($supply): bool
    {
        if ($supply->status === 'RECEIVED') {
            throw new BusinessRuleException('Impossible d\'annuler cet approvisionnement car les stocks ont été déjà réceptionnés.');
        }
        return $this->supply_repository->cancel($supply);
    }


    public function addSupplyAllocation(Supply $supply, $data): Supply
    {
        $nb_partially_dispatched = 0;
        return DB::transaction(function () use ($supply, $data, $nb_partially_dispatched) {
            $store_id = $data['store_id'];

            foreach ($data['supply_details'] as $key => $supply_detail_line) {

                $quantity_stored = (int) $supply_detail_line['quantity_stored'];

                if ($quantity_stored > 0) {
                    $supply_detail = $this->supply_repository->getSupplyDetailById($supply_detail_line['supply_detail_id']);
                    $product_id = $supply_detail->product_id ?? null;

                    // Calculer la quantité restante à dispatcher pour la ligne d'appro
                    $availability_quantity = $supply_detail->quantity - $this->checkQuantityDispatched($supply_detail);

                    // Vérifier si la quantité restante à dispatcher est inférieure à la quantité qu'on veut dispatcher
                    if ($availability_quantity < $quantity_stored) {
                        throw new BusinessRuleException('La quantité à dispatcher est supérieure à la quantité disponible à la ligne ' . $key + 1);
                    }

                    // Mise à jour du stock
                    $product_store = ProductStore::where('product_id', $product_id)
                        ->where('store_id', $store_id)->first();
                        
                    if ($product_store) {
                        $product_store->increment('stock', $quantity_stored);
                    } else {
                        ProductStore::create([
                            'product_id' => $product_id,
                            'store_id' => $store_id,
                            'stock' => $quantity_stored,
                        ]);
                    }
               
                    $this->supply_repository->createSupplyAllocation([
                        'supply_detail_id' => $supply_detail->id,
                        'store_id' => $store_id,
                        'quantity_stored' => $quantity_stored,
                        'quantity_after' => $product_store == null ? $quantity_stored : $product_store->stock,
                        'ugs' => $supply_detail->product?->ugs
                    ]);

                    $total_quantity_stored_by_product = SupplyAllocation::where('supply_detail_id', $supply_detail->id)->sum('quantity_stored');

                    if ($supply_detail->quantity != $total_quantity_stored_by_product) {
                        $nb_partially_dispatched++;
                    }
                }
            }


            if ($nb_partially_dispatched == 0) {
                $supply->status = 'STORED';
            } else {
                $supply->status = 'PARTIAL_STORED';
            }
            $supply->save();

            return $supply;
        });
    }

    public function checkQuantityDispatched(SupplyDetail $supply_detail)
    {
        return SupplyAllocation::where('supply_detail_id', $supply_detail->id)->sum('quantity_stored');
    }

    public function deleteSupplyAllocation(SupplyDetail $supply_detail, Store $store): bool
    {
        return DB::transaction(function () use ($supply_detail, $store) {
            $allocation = SupplyAllocation::where('supply_detail_id', $supply_detail->id)
                ->where('store_id', $store->id)->first();
            if (!$allocation) {
                throw new ModelNotFoundException('Données d\'entreposage à supprimer non trouvées');
            }
            // Récupérer le stock du produit dans le magasin concerné 
            $product_store = ProductStore::where('product_id', $supply_detail->product_id)
                ->where('store_id', $store->id)->first();
            if ($product_store) {
                $available_stock = $product_store->stock;
                // Vérifier si la quantité à sortir du stock est disponible
                if ($available_stock < $allocation->quantity_stored) {
                    throw new BusinessRuleException('Impossible de supprimer cette ligne car la quantité en stock est inférieure à la quantité à déstocker.');
                }
                $product_store->decrement('stock', $allocation->quantity_stored);
            }
            return $this->supply_repository->deleteSupplyAllocation($allocation);
        });
    }

    public function setSupplyStatus($supply, $request)
    {
        return $this->supply_repository->updateStatus($supply, $request->status);
    }

}
