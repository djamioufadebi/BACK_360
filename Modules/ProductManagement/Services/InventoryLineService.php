<?php

namespace Modules\ProductManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ProductManagement\Entities\Inventory;
use Modules\ProductManagement\Entities\InventoryLine;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Repositories\Eloquent\InventoryLineRepository;

class InventoryLineService 
{
    public function __construct(protected InventoryLineRepository $inventory_repository) {}

    public function getAllInventoryLines(Inventory $inventory, Request $request): AnonymousResourceCollection
    {
        return $this->inventory_repository->all($inventory, $request);
    }

    public function createInventoryLine(Inventory $inventory, array $payload): InventoryLine
    {
        return DB::transaction(function() use ($inventory, $payload) {
            return $this->inventory_repository->create($inventory, $payload);
        });
    }

    public function updateInventoryLine(Inventory $inventory, InventoryLine $inventory_line, array $payload): InventoryLine
    {
        return DB::transaction(function() use ($inventory, $inventory_line, $payload){
            return $this->inventory_repository->update($inventory, $inventory_line, $payload);
        });
    }

    public function deleteInventoryLine(Inventory $inventory, InventoryLine $inventory_line): bool
    {
        return $this->inventory_repository->delete($inventory, $inventory_line);
    }

    public function findByUuid(string $uuid): ?InventoryLine
    {
        return $this->inventory_repository->findByUuid($uuid);
    }

    public function findById(int $id): ?InventoryLine
    {
        return $this->inventory_repository->findById($id);
    }
}