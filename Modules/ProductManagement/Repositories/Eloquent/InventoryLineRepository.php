<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\ProductManagement\Entities\Inventory;
use Modules\ProductManagement\Entities\InventoryLine;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Transformers\InventoryLineResource;

class InventoryLineRepository 
{
    use DynamicQueryTrait;

    public function all(Inventory $inventory , Request $request): AnonymousResourceCollection
    {
        $query = InventoryLine::with(['inventory'])->where('inventory_id', $inventory->id);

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

        return InventoryLineResource::collection($anomalies);
    }

    public function findById(int $id): ?InventoryLine
    {
        $inventory_line = InventoryLine::with(['inventory', 'creator', 'editor', 'product'])->find($id);
        if (! $inventory_line) {
            throw new ModelNotFoundException('Ligne d inventaire non trouvée');
        }

        return $inventory_line;
    }

    public function findByUuid(string $uuid): ?InventoryLine
    {
        $inventory_line = InventoryLine::with(['inventory', 'creator', 'editor', 'product'])->where('uuid', $uuid)->first();
        if (! $inventory_line) {
            throw new ModelNotFoundException('Ligne d inventaire non trouvée');
        }

        return $inventory_line;
    }

    public function create(Inventory $inventory, array $data): InventoryLine
    {
        $data['inventory_id'] = $inventory->id;
        return InventoryLine::create($data);
    }

    public function update(Inventory $inventory, InventoryLine $inventory_line, array $data): InventoryLine
    {
        $data['inventory_id'] = $inventory->id;
        $inventory_line->update($data);

        return $inventory_line->refresh();
    }

    public function delete(Inventory $inventory, InventoryLine $inventory_line): bool
    {
        $inventory_line->delete();

        return true;
    }
}