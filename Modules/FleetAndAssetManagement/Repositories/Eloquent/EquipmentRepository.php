<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\EquipmentRepositoryInterface;

class EquipmentRepository implements EquipmentRepositoryInterface
{

    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Equipment::with(['equipmentType', 'assignments', 'movements', 'documents', 'logbookEntries', 'anomalies', 'currentHolder', 'maintenanceJobs', 'maintenancePlans']);

        $searchable = [ 
            'name',
            'brand',
            'model',
            'serial_number',
            'status',
            'is_active'
        ];

        $query->orderByDesc('created_at');
        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $equipments = $this->applyDynamicPagination($q, $request, $searchable);

        return EquipmentResource::collection($equipments);
    }

    public function findById(int $id): ?Equipment
    {
        $equipment = Equipment::with([
          'equipmentType',
          'assignments',
          'movements',
          'documents',
          'logbookEntries',
          'anomalies',
          'currentHolder',
          'maintenanceJobs',
          'maintenancePlans',
          'creator',
          'editor'
        ])->find($id);

        if (!$equipment) {
            throw new ModelNotFoundException('Equipement non trouvé');
        }
        return $equipment;
    }

    public function findByUuid(string $uuid): ?Equipment
    {
        $equipment = Equipment::with(['equipmentType',
          'assignments',
          'movements',
          'documents',
          'logbookEntries',
          'anomalies',
          'currentHolder',
          'maintenanceJobs',
          'maintenancePlans',
          'creator',
          'editor'])->where('uuid', $uuid)->first();

        if (!$equipment) {
            throw new ModelNotFoundException('Equipement non trouvé');
        }
        return $equipment;
    }

    public function create(array $data): Equipment
    {
        return Equipment::create($data);
    }

    public function update(Equipment $equipment, array $data): Equipment
    {
        $equipment->update($data);
        return $equipment->refresh();
    }

    public function delete(Equipment $equipment): bool
    {
        return (bool) $equipment->delete();
    }

    
}
