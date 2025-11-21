<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\EquipmentTypeResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\EquipmentTypeRepositoryInterface;

class EquipmentTypeRepository implements EquipmentTypeRepositoryInterface
{
    use DynamicQueryTrait;

   public function all(Request $request): AnonymousResourceCollection
    {
        $query = EquipmentType::with(['type','equipments','creator','editor']);

        $searchable = ['name', 'description','characteristic','is_active'];

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $equipments = $this->applyDynamicPagination($q, $request, $searchable);

        return EquipmentTypeResource::collection($equipments);
    }

    public function findById(int $id): ?EquipmentType
    {
        return EquipmentType::with(['type','equipments','creator','editor'])->find($id);
    }

    public function findByUuid(string $uuid): ?EquipmentType
    {
        return EquipmentType::with(['type','equipments','creator','editor'])->where('uuid',$uuid)->first();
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
}