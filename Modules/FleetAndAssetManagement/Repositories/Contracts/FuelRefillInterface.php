<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\FleetAndAssetManagement\Entities\FuelRefill;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface FuelRefillInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?FuelRefill;
    public function findByUuid(string $uuid): ?FuelRefill;
    public function create(array $data): FuelRefill;
    public function update(FuelRefill $fuelrefill, array $data): FuelRefill;
    public function delete(FuelRefill $fuelrefill): bool;
}