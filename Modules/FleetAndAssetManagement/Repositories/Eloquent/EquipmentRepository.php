<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\EquipmentRepositoryInterface;

class EquipmentRepository implements EquipmentRepositoryInterface
{

    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Equipment::with(['type', 'currentSite', 'currentDriver']);

        $searchable = ['name', 'brand', 'model', 'plate_number'];

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $equipments = $this->applyDynamicPagination($q, $request, $searchable);

        return EquipmentResource::collection($equipments);
    }

    public function findById(int $id): ?Equipment
    {
        return Equipment::with(['type', 'assignments', 'documents'])->find($id);
    }

    public function findByUuid(string $uuid): ?Equipment
    {
        return Equipment::with(['type', 'assignments', 'documents'])->where('uuid', $uuid)->first();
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
