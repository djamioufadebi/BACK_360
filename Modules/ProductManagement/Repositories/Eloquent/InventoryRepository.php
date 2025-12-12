<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\ProductManagement\Entities\Inventory;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Transformers\InventoryListResource;
use Modules\ProductManagement\Repositories\Contracts\InventoryInterface;

class InventoryRepository implements InventoryInterface
{
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Inventory::with(['store', 'creator', 'editor', 'validator', 'lines']);

        $searchable = [
                    'title', 
        'description', 
        'inventory_date', 
        'store_id',
        'status', 
        'created_by', 
        'validated_by',
        'started_at',
        'completed_at',
        'validated_at',
        'created_by',
        'updated_by',
            'created_at',
            'updated_at', ];

        $query->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $anomalies = $this->applyDynamicPagination($q, $request, $searchable);

        return InventoryListResource::collection($anomalies);
    }

    public function findById(int $id): ?Inventory
    {
        $inventory = Inventory::with(['store', 'creator', 'editor', 'validator', 'lines'])->find($id);
        if (! $inventory) {
            throw new ModelNotFoundException('Inventaire non trouvée');
        }

        return $inventory;
    }

    public function findByUuid(string $uuid): ?Inventory
    {
        $inventory = Inventory::with(['store', 'creator', 'editor', 'validator', 'lines'])->where('uuid', $uuid)->first();
        if (! $inventory) {
            throw new ModelNotFoundException('Inventaire non trouvée');
        }

        return $inventory;
    }

    public function create(array $data): Inventory
    {
        return Inventory::create($data);
    }

    public function update(Inventory $inventory, array $data): Inventory
    {
        $inventory->update($data);

        return $inventory->refresh();
    }

    public function delete(Inventory $inventory): bool
    {
        $inventory->delete();

        return true;
    }
}