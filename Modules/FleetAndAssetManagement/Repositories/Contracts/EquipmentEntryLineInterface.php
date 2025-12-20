<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentEntryLine;
use Illuminate\Http\Request;

interface EquipmentEntryLineInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?EquipmentEntryLine;
    public function findByUuid(string $uuid): ?EquipmentEntryLine;
    public function create(array $data): EquipmentEntryLine;
    public function update(EquipmentEntryLine $equipment_entry_line, array $data): EquipmentEntryLine;
    public function delete(EquipmentEntryLine $equipment_entry_line): bool;
}