<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface EquipmentTypeRepositoryInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?EquipmentType;
    public function findByUuid(string $uuid): ?EquipmentType;
    public function create(array $data): EquipmentType;
    public function update(EquipmentType $equipment, array $data): EquipmentType;
    public function delete(EquipmentType $equipment): bool;
}