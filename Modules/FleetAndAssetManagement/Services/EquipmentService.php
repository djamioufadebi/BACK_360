<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentRepository;

class EquipmentService 
{
     public function __construct(protected EquipmentRepository $equipment_repository) {}

    public function getAll(Request $request): AnonymousResourceCollection
    {
        return $this->equipment_repository->all($request);
    }

    public function createEquipment(array $payload): Equipment
    {
        return DB::transaction(function() use ($payload) {
            return $this->equipment_repository->create($payload);
        });
    }

    public function updateEquipment(Equipment $equipment, array $payload): Equipment
    {
        return DB::transaction(function() use ($equipment,$payload){
            return $this->equipment_repository->update($equipment,$payload);
        });
    }

    public function deleteEquipment(Equipment $equipment): bool
    {
        return $this->equipment_repository->delete($equipment);
    }

    public function findByUuid(string $uuid): ?Equipment
    {
        return $this->equipment_repository->findByUuid($uuid);
    }

    public function findById(int $id): ?Equipment
    {
        return $this->equipment_repository->findById($id);
    }

    public function getInventorySummary(Request $request): array
    {
        return $this->equipment_repository->getInventorySummary($request);
    }
}