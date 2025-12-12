<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\ProductManagement\Entities\Inventory;
use Modules\ProductManagement\Entities\InventoryLine;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface InventoryLineInterface
{
    public function all(Inventory $inventory, Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?InventoryLine;
    public function findByUuid(string $uuid): ?InventoryLine;
    public function create(Inventory $inventory, array $data): InventoryLine;
    public function update(Inventory $inventory, InventoryLine $inventory_line, array $data): InventoryLine;
    public function delete(Inventory $inventory, InventoryLine $inventory_line): bool;
}