<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJobSparePart;

interface MaintenanceJobSparePartInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?MaintenanceJobSparePart;
    public function findByUuid(string $uuid): ?MaintenanceJobSparePart;
    public function create(array $data): MaintenanceJobSparePart;
    public function update(MaintenanceJobSparePart $maintenance_job_spare_part, array $data): MaintenanceJobSparePart;
    public function delete(MaintenanceJobSparePart $maintenance_job_spare_part): bool;
}