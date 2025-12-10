<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentDocument;

interface EquipmentDocumentInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?EquipmentDocument;
    public function findByUuid(string $uuid): ?EquipmentDocument;
    public function create(array $data): EquipmentDocument;
    public function update(EquipmentDocument $equipmentDocument, array $data): EquipmentDocument;
    public function delete(EquipmentDocument $equipmentDocument): bool;
}