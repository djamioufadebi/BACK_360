<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentRepository;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentTypeRepository;
use Modules\HRManagement\Repositories\Eloquent\DepartmentRepository;

class EquipmentService
{
    public function __construct(protected EquipmentRepository $equipment_repository, protected EquipmentTypeRepository $equipment_type_repository, protected DepartmentRepository $department_repository) {}

    public function getAll(Request $request): AnonymousResourceCollection
    {
        return $this->equipment_repository->all($request);
    }

    public function createEquipment(array $payload): Equipment
    {
        return DB::transaction(function () use ($payload) {

            $equipmentType = $this->equipment_type_repository->findById($payload['equipment_type_id']);
            $categoryId = $equipmentType->properties_category_id;
            $department = $this->department_repository->findById($payload['department_id']);

            $payload['code'] = generateAssetReference(
                categoryId: $categoryId,
                directionCode: $department->code,
                acquisitionDate: $payload['acquisition_date'] ?? now()
            );

            $equipment = $this->equipment_repository->create($payload);

            return $equipment;
        });
    }

    public function updateEquipment(Equipment $equipment, array $payload): Equipment
    {
        return DB::transaction(function () use ($equipment, $payload) {
            // if (isset($payload['regenerate_reference']) && $payload['regenerate_reference']) {
            //     $categoryId = $equipment->equipmentType->propertiesCategory->id;
            //     $directionCode = $equipment->currentHolder?->department?->code ?? 'DPR';
            //
            //     $payload['reference'] = generateAssetReference(
            //         categoryId: $categoryId,
            //         directionCode: $directionCode,
            //         acquisitionDate: $equipment->acquisition_date,
            //         equipment: $equipment  // ← important pour exclure l'ancien code du lock
            //     );
            // }
            $equipment = $this->equipment_repository->update($equipment, $payload);

            return $equipment;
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
