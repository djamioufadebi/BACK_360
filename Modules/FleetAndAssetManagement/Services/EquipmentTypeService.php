<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentTypeRepository;

class EquipmentTypeService 
{
      public function __construct(protected EquipmentTypeRepository $equipment_repository) {}
    public function getAll(Request $request): AnonymousResourceCollection
    {
        return $this->equipment_repository->all($request);
    }

    public function findById(int $id): ?EquipmentType
    {
        return $this->equipment_repository->findById($id);
    }

    public function createEquipmentType(array $data): EquipmentType
    {
        $equipment_type = $this->equipment_repository->create($data);
        return $equipment_type;
    }

    public function updateEquipmentType(EquipmentType $equipment, array $payload): EquipmentType
    {
        $equipment_type = $this->equipment_repository->update($equipment, $payload);
        return $equipment_type;
    }

    public function deleteEquipmentType(EquipmentType $equipment): bool
    {
        return $this->equipment_repository->delete($equipment);
    }


    public function activateEquipmentType(EquipmentType $equipment): EquipmentType
    {
        $equipment = $this->equipment_repository->activate($equipment);
        return $equipment;
    }
}