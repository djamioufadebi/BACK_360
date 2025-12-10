<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\FuelRefill;
use Modules\FleetAndAssetManagement\Repositories\Contracts\FuelRefillInterface;
use Modules\FleetAndAssetManagement\Transformers\FuelRefillListResource;

class FuelRefillRepository implements FuelRefillInterface
{
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = FuelRefill::with(['equipment']);

        $searchable = ['equipment_id',
            'date',
            'liters',
            'price_per_liter',
            'cost',
            'supplier_id',
            'odometer_at_refill',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'];

        $query->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $fuelrefills = $this->applyDynamicPagination($q, $request, $searchable);

        return FuelRefillListResource::collection($fuelrefills);
    }

    public function findById(int $id): ?FuelRefill
    {
        $fuelrefill = FuelRefill::with(['equipment', 'creator', 'editor', 'supplier'])->find($id);
        if (!$fuelrefill) {
            throw new ModelNotFoundException('Recharge non trouvée');
        }

        return $fuelrefill;
    }

    public function findByUuid(string $uuid): ?FuelRefill
    {
        $fuelrefill = FuelRefill::with(['equipment', 'creator', 'editor', 'supplier'])->where('uuid', $uuid)->first();
        if (!$fuelrefill) {
            throw new ModelNotFoundException('Recharge non trouvée');
        }

        return $fuelrefill;
    }

    public function create(array $data): FuelRefill
    {
        return FuelRefill::create($data);
    }

    public function update(FuelRefill $fuelrefill, array $data): FuelRefill
    {
        $fuelrefill->update($data);

        return $fuelrefill->refresh();
    }

    public function delete(FuelRefill $fuelrefill): bool
    {
        $fuelrefill->delete();

        return true;
    }
}
