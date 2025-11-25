<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use App\Traits\DynamicQueryTrait;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentMovement;
use Modules\FleetAndAssetManagement\Transformers\EquipmentMovementResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\EquipmentMovementInterface;

class EquipmentMovementRepository implements EquipmentMovementInterface
{

    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = EquipmentMovement::with(['equipment', 'fromSite', 'toSite', 'driver', 'creator', 'editor'])
            ->orderByDesc('started_at');

        $searchable = [
            'from_site_id',
            'to_site_id',
            'driver_id',
            'started_at',
            'ended_at',
            'purpose',
            'odometer_start',
            'odometer_end',
            'horameter_start',
            'horameter_end',
            'fuel_used',
            'notes',
        ];

        $query->orderByDesc('started_at');
        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $equipments = $this->applyDynamicPagination($q, $request, $searchable);

        return EquipmentMovementResource::collection($equipments);
    }

    public function findById(int $id): ?EquipmentMovement
    {
        $m = EquipmentMovement::with(['equipment', 'fromSite', 'toSite', 'driver', 'creator', 'editor'])->find($id);
        if (!$m) throw new ModelNotFoundException('Mouvement non trouvé');
        return $m;
    }

    public function findByUuid(string $uuid): ?EquipmentMovement
    {
        $m = EquipmentMovement::with(['equipment', 'fromSite', 'toSite', 'driver', 'creator', 'editor'])->where('uuid', $uuid)->first();
        if (!$m) throw new ModelNotFoundException('Mouvement non trouvé');
        return $m;
    }

    public function create(array $data): EquipmentMovement
    {
        $movement = EquipmentMovement::create($data);
        return $movement->refresh();
    }

    public function update(EquipmentMovement $movement, array $data): EquipmentMovement
    {
        $movement->update($data);
        return $movement->refresh();
    }

    public function delete(EquipmentMovement $movement): bool
    {
        return (bool)$movement->delete();
    }
}
