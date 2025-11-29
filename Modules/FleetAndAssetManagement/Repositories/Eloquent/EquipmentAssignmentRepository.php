<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentAssignment;
use Modules\FleetAndAssetManagement\Transformers\EquipmentAssignmentResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\EquipmentAssignmentInterface;

class EquipmentAssignmentRepository implements EquipmentAssignmentInterface
{

    use DynamicQueryTrait;
    
    public function all(Request $request) : AnonymousResourceCollection
    {
        $query = EquipmentAssignment::with(['equipment', 'assignable', 'returnedBy', 'creator', 'editor'])
            ->orderByDesc('assigned_at');

      $searchable = [
            'equipment_id',
            'assignable_type',
            'assignable_id',
            'assigned_at',
            'horameter_start',
            'odometer_start',
            'notes'
        ];

        $query->orderByDesc('created_at');
        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $equipments = $this->applyDynamicPagination($q, $request, $searchable);

        return EquipmentAssignmentResource::collection($equipments);
    }

    public function findById(int $id): ?EquipmentAssignment
    {
        $a = EquipmentAssignment::with(['equipment','assignable','returnedBy','creator','editor'])->find($id);
        if (!$a) throw new ModelNotFoundException('Affectation non trouvée');
        return $a;
    }

    public function findByUuid(string $uuid): ?EquipmentAssignment
    {
        $a = EquipmentAssignment::with(['equipment','assignable','returnedBy','creator','editor'])->where('uuid', $uuid)->first();
        if (!$a) throw new ModelNotFoundException('Affectation non trouvée');
        return $a;
    }

    public function create(array $data): EquipmentAssignment
    {
        return EquipmentAssignment::create($data);
    }

    public function update(EquipmentAssignment $assignment, array $data): EquipmentAssignment
    {
        $assignment->update($data);
        return $assignment->refresh();
    }

    public function delete(EquipmentAssignment $assignment): bool
    {
        return (bool)$assignment->delete();
    }

}