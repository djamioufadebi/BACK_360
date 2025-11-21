<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Illuminate\Http\Request;

interface EquipmentRepositoryInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?Equipment;
    public function findByUuid(string $uuid): ?Equipment;
    public function create(array $data): Equipment;
    public function update(Equipment $equipment, array $data): Equipment;
    public function delete(Equipment $equipment): bool;
}