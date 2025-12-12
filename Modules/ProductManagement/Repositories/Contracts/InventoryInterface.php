<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\ProductManagement\Entities\Inventory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface InventoryInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?Inventory;
    public function findByUuid(string $uuid): ?Inventory;
    public function create(array $data): Inventory;
    public function update(Inventory $inventory, array $data): Inventory;
    public function delete(Inventory $inventory): bool;
}