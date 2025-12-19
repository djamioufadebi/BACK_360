<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\EquipmentTypeResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\EquipmentTypeRepositoryInterface;

class EquipmentTypeRepository implements EquipmentTypeRepositoryInterface
{
    use DynamicQueryTrait;

   public function all(Request $request): AnonymousResourceCollection
    {
        $query = EquipmentType::with(['equipments','creator','editor', 'propertiesCategory']);

        $searchable = ['name', 'description','characteristic','is_active'];

        $query->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $equipments = $this->applyDynamicPagination($q, $request, $searchable);

        return EquipmentTypeResource::collection($equipments);
    }

    public function findById(int $id): ?EquipmentType
    {
            $equipmentType = EquipmentType::with(['equipments','creator','editor', 'propertiesCategory'])->find($id);
            if(!$equipmentType){
            throw new ModelNotFoundException('Type d\'équipement non trouvé');
        }
        return $equipmentType;
    }

    public function findByUuid(string $uuid): ?EquipmentType
    {
        $equipmentType = EquipmentType::with(['equipments','creator','editor', 'propertiesCategory'])->where('uuid',$uuid)->first();
        if(!$equipmentType){
            throw new ModelNotFoundException('Type d\'équipement non trouvé');
        }
        return $equipmentType;
    }

    public function create(array $data): EquipmentType
    {
        return EquipmentType::create($data);
    }

    public function update(EquipmentType $equipment, array $data): EquipmentType
    {
        $equipment->update($data);
        return $equipment->refresh();
    }

    public function delete(EquipmentType $equipment): bool
    {
        return (bool) $equipment->delete();
    }

    public function activate(EquipmentType $equipment): EquipmentType
    {
        $equipment->is_active = !$equipment->is_active;
        $equipment->update(['is_active' => $equipment->is_active]);
        return $equipment->refresh();
    }
}