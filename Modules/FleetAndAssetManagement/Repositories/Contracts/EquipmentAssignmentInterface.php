<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentAssignment;

interface EquipmentAssignmentInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?EquipmentAssignment;
    public function findByUuid(string $uuid): ?EquipmentAssignment;
    public function create(array $data): EquipmentAssignment;
    public function update(EquipmentAssignment $equipment, array $data): EquipmentAssignment;
    public function delete(EquipmentAssignment $equipment): bool;
}
