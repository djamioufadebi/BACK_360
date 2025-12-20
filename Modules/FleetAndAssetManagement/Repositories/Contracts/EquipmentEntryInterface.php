<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentEntry;

interface EquipmentEntryInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?EquipmentEntry;
    public function findByUuid(string $uuid): ?EquipmentEntry;
    public function create(array $data): EquipmentEntry;
    public function update(EquipmentEntry $equipment_entry, array $data): EquipmentEntry;
    public function delete(EquipmentEntry $equipment_entry): bool;
}