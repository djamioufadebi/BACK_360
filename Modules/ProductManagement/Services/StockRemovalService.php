<?php

namespace Modules\ProductManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exceptions\BusinessRuleException;
use Modules\HRManagement\Entities\Employee;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\ProductStore;
use Modules\ProductManagement\Entities\StockRemoval;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ClientManagement\Repositories\Eloquent\ClientRepository;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Eloquent\EmployeeRepository;
use Modules\ProductManagement\Repositories\Eloquent\ProductRepository;
use Modules\ProductManagement\Repositories\Eloquent\StockRemovalRepository;

class StockRemovalService
{
    public function __construct(
        protected StockRemovalRepository $stock_removal_repository,
        protected ProductRepository $product_repository,
        protected ClientRepository $client_repository,
        protected EmployeeRepository $employee_repository
    ) {}

    public function getStockRemovals(Request $request): AnonymousResourceCollection
    {
        return $this->stock_removal_repository->getStockRemovals($request);
    }

    public function getStockRemovalByUuid($uuid): StockRemoval
    {
        $stock_removal = $this->stock_removal_repository->getStockRemovalByUuid($uuid);
        if (! $stock_removal) {
            throw new ModelNotFoundException('Sortie de stock non trouvée.');
        }
        return $stock_removal;
    }


    public function createStockRemoval(Store $store, $data): StockRemoval
    {
        $next_order_id = getNextModelID(StockRemoval::class);
        $receiver = null;
        if ($data['type'] === 'client') {
            // S'il s'agit d'un client
            $receiver = $this->client_repository->getClientByUuid($data['receiver_uuid']);
            if (!$receiver) {
                throw new ModelNotFoundException('Client non trouvé.');
            }
        } elseif ($data['type'] === 'employee') {
            $receiver = $this->employee_repository->findByUuid($data['receiver_uuid']);
            if (!$receiver) {
                throw new ModelNotFoundException('Employé non trouvé.');
            }
        } else {
            // Gérer le cas où le type est invalide
            throw new BusinessRuleException('Destinataire non trouvé. Le type doit être "client" ou "employé".');
        }

        return DB::transaction(function () use ($data, $next_order_id, $store, $receiver) {
            $stock_removal = $this->stock_removal_repository->create([
                'reference' => generateRegistration('ST', $next_order_id),
                'removal_date' => date('Y-m-d'),
                'reason' => $data['reason'],
                'receiver_id' => $receiver->id,
                'receiver_type' => get_class($receiver),
                'store_id' => $store->id,
            ]);

            foreach ($data['products'] as $key => $product) {
                $product_id = $product['product_id'] ?? null;
                $quantity = $product['quantity'] ?? null;
                $unit_price = (int) $product['unit_price'] ?? null;

                // Vérifier si la quantité est suffisante pour une sortie de stock
                $product_store = ProductStore::where('product_id', $product_id)
                    ->where('store_id', $store->id)->first();

                if ($product_store && $product_store->stock >= $quantity) {
                    $product_store->decrement('stock', $quantity);
                } else {
                    throw new BusinessRuleException('Impossible de faire la sortie de stock à la ligne ' . $key + 1 .
                        '.La quantité à sortir est peut être supérieure au stock disponible. Vérifiez votre stock');
                }

                // Rechercher le produit
                $product = $this->product_repository->findById($product_id);
                if (!$product) {
                    throw new ModelNotFoundException('Produit non trouvé');
                }

                $stock_removal->stock_removal_details()->create([
                    'product_id' => $product_id,
                    'quantity' => $quantity,
                    'unit_price' => $unit_price,
                    'sub_total' => $quantity * $unit_price,
                    'ugs' => $product?->ugs
                ]);
            }

            return $stock_removal;
        });
    }



    public function deleteStockRemoval($uuid): bool
    {
        return $this->stock_removal_repository->delete($uuid);
    }


    /**
     * Annuler une sortie
     *
     * @param  mixed $stock_removal
     * @return bool
     */
    public function cancelStockRemoval($stock_removal): bool
    {
        return DB::transaction(function () use ($stock_removal) {
            // Récupérer le détail de la sortie de stock
            $stock_removal_details = $this->stock_removal_repository->getStockRemovalsDetails($stock_removal);
            // Remettre le stock dans le magasin concerné pour chaque produit
            foreach ($stock_removal_details as $line) {
                // Rechercher la ligne dans ProductSore
                $product_store = ProductStore::where('product_id', $line->product_id)
                    ->where('store_id', $stock_removal->store_id)->first();
                if ($product_store) {
                    //  Ajouter le stock
                    $product_store->increment('stock', $line->quantity);
                }
            }
            // $stock_removal->update(['status' => 'CANCELED']);

            return true;
        });
    }
}
