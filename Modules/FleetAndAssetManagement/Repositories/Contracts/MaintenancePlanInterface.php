<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\FleetAndAssetManagement\Entities\MaintenancePlan;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MaintenancePlanInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?MaintenancePlan;
    public function findByUuid(string $uuid): ?MaintenancePlan;
    public function create(array $data): MaintenancePlan;
    public function update(MaintenancePlan $maintenance_plan, array $data): MaintenancePlan;
    public function delete(MaintenancePlan $maintenance_plan): bool;
}