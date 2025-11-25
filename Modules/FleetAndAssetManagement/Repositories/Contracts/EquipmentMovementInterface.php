<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentMovement;
use Illuminate\Http\Request;

interface EquipmentMovementInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?EquipmentMovement;
    public function findByUuid(string $uuid): ?EquipmentMovement;
    public function create(array $data): EquipmentMovement;
    public function update(EquipmentMovement $equipmentMovement, array $data): EquipmentMovement;
    public function delete(EquipmentMovement $equipmentMovement): bool;
}