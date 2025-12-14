<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Modules\FleetAndAssetManagement\Entities\FuelRefill;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\FuelRefillRepository;

class FuelRefillService
{
    public function __construct(protected FuelRefillRepository $fuel_refill_repository) {}

    public function getAllRefills(Request $request): AnonymousResourceCollection
    {
        return $this->fuel_refill_repository->all($request);
    }

    public function createRefill(array $payload): FuelRefill
    {
        return DB::transaction(function () use ($payload) {
            if (isset($payload['price_per_liter']) && !empty($payload['price_per_liter']) && isset($payload['liters']) && !empty($payload['liters'])) {
                $payload['cost'] = $payload['price_per_liter'] * $payload['liters'];
            }

            $fuel_refill = $this->fuel_refill_repository->create($payload);

            return $fuel_refill;
        });
    }

    public function updateRefill(FuelRefill $fuel_refill, array $payload): FuelRefill
    {
        return DB::transaction(function () use ($fuel_refill, $payload) {
            if (isset($payload['price_per_liter']) && !empty($payload['price_per_liter']) && isset($payload['liters']) && !empty($payload['liters'])) {
                $payload['cost'] = $payload['price_per_liter'] * $payload['liters'];
            }
            else {
                $payload['cost'] = $fuel_refill->price_per_liter * $fuel_refill->liters;
            }

            return $this->fuel_refill_repository->update($fuel_refill, $payload);
        });
    }

    public function deleteRefill(FuelRefill $fuel_refill): bool
    {
        return $this->fuel_refill_repository->delete($fuel_refill);
    }

    public function findByUuid(string $uuid): ?FuelRefill
    {
        return $this->fuel_refill_repository->findByUuid($uuid);
    }

    public function findById(int $id): ?FuelRefill
    {
        return $this->fuel_refill_repository->findById($id);
    }
}
