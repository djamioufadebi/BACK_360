<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJob;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MaintenanceJobInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?MaintenanceJob;
    public function findByUuid(string $uuid): ?MaintenanceJob;
    public function create(array $data): MaintenanceJob;
    public function update(MaintenanceJob $maintenance_job, array $data): MaintenanceJob;
    public function delete(MaintenanceJob $maintenance_job): bool;
}