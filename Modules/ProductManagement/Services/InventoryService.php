<?php

namespace Modules\ProductManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exceptions\BusinessRuleException;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Entities\Inventory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Repositories\Eloquent\InventoryRepository;

class InventoryService
{
    public function __construct(protected InventoryRepository $inventory_repository) {}

    public function getAllInventories(Request $request): AnonymousResourceCollection
    {
        return $this->inventory_repository->all($request);
    }

    public function createInventory(array $payload): Inventory
    {
        return DB::transaction(function () use ($payload) {
            return $this->inventory_repository->create($payload);
        });
    }

    public function updateInventory(Inventory $inventory, array $payload): Inventory
    {
        return DB::transaction(function () use ($inventory, $payload) {
            return $this->inventory_repository->update($inventory, $payload);
        });
    }

    public function deleteInventory(Inventory $inventory): bool
    {
        return $this->inventory_repository->delete($inventory);
    }

    public function findByUuid(string $uuid): ?Inventory
    {
        return $this->inventory_repository->findByUuid($uuid);
    }

    public function findById(int $id): ?Inventory
    {
        return $this->inventory_repository->findById($id);
    }

    public function startInventory(Inventory $inventory)
    {
        DB::transaction(function () use ($inventory) {
            $products = Product::whereHas('stocks', fn ($q) => $q->where('store_id', $inventory->store_id))
                ->with(['stocks' => fn ($q) => $q->where('store_id', $inventory->store_id)])
                ->get();

            foreach ($products as $product) {
                $stock = $product->stocks->first();
                $qty = $stock?->quantity ?? 0;

                $inventory->lines()->create([
                    'product_id' => $product->id,
                    'system_quantity' => $qty,
                    'physical_quantity' => $qty,
                    'difference' => 0,
                ]);
            }

            $inventory->update([
                'status' => 'in_progress',
                'started_at' => now(),
            ]);
        });
    }

    public function validateInventory(Inventory $inventory)
    {
        $user = auth()->user();
        DB::transaction(function () use ($inventory, $user) {
            foreach ($inventory->lines as $line) {
                if ($line->difference != 0) {
                    $stock = Stock::where('product_id', $line->product_id)
                        ->where('store_id', $inventory->store_id)
                        ->first();
                    if ($stock) {
                        $stock->quantity = $line->physical_quantity;
                        $stock->save();
                    }
                }
            }

            $inventory->update([
                'status' => 'validated',
                'validated_by' => $user->id,
                'validated_at' => now(),
            ]);
        });
    }


    public function completeInventory(Inventory $inventory)
    {
        $inventory->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }


    public function cancelInventory(Inventory $inventory)
    {
        $inventory->update([
            'status' => 'canceled',
        ]);
    }


}
