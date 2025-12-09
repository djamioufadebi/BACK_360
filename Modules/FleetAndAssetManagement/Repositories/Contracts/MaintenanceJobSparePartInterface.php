<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJob;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJobSparePart;

interface MaintenanceJobSparePartInterface
{
    public function all(MaintenanceJob $maintenance_job ,Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?MaintenanceJobSparePart;
    public function findByUuid(string $uuid): ?MaintenanceJobSparePart;
    public function create(MaintenanceJob $maintenance_job, array $data): MaintenanceJobSparePart;
    public function update(MaintenanceJob $maintenance_job, MaintenanceJobSparePart $maintenance_job_spare_part, array $data): MaintenanceJobSparePart;
    public function delete(MaintenanceJob $maintenance_job, MaintenanceJobSparePart $maintenance_job_spare_part): bool;
}