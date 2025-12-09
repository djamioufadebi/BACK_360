<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJob;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJobSparePart;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\MaintenanceJobRepository;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\MaintenanceJobSparePartRepository;

class MaintenanceJobSparePartService 
{
     public function __construct(
        protected MaintenanceJobSparePartRepository $maintenance_job_spare_part_repository,
        protected MaintenanceJobRepository $maintenance_job_repository
    ) {}

    public function getAll(MaintenanceJob $maintenance_job,Request $request) : AnonymousResourceCollection
    {
        return $this->maintenance_job_spare_part_repository->all($maintenance_job, $request);
    }

    public function findById(int $id) : ?MaintenanceJobSparePart
    {
        return $this->maintenance_job_spare_part_repository->findById($id);
    }

    public function findByUuid(string $uuid) : ?MaintenanceJobSparePart
    {
        return $this->maintenance_job_spare_part_repository->findByUuid($uuid);
    }

    public function createMaintenanceJobSparePart(MaintenanceJob $maintenance_job, array $data) : MaintenanceJobSparePart
    {
        return DB::transaction(function() use ($data, $maintenance_job) {
            $data['total_price'] = $data['quantity'] * $data['unit_price'];
            $maintenance_job_spare_part = $this->maintenance_job_spare_part_repository->create($maintenance_job, $data);
            // mettre à jour coût du job
            $job = $this->maintenance_job_repository->findById($maintenance_job->id);
            $job->cost = ($job->cost ?? 0) + $data['total_price'];
            $job->save();
            return $maintenance_job_spare_part;
        });
    }

    public function updateMaintenanceJobSparePart(MaintenanceJob $maintenance_job, MaintenanceJobSparePart $maintenance_job_spare_part, array $data) : MaintenanceJobSparePart
    {
        return DB::transaction(function() use ($maintenance_job_spare_part, $data, $maintenance_job) {

            if (isset($data['quantity']) || isset($data['unit_price'])) {
                $quantity = $data['quantity'] ?? $maintenance_job_spare_part->quantity;
                $unit = $data['unit_price'] ?? $maintenance_job_spare_part->unit_price;
                $data['total_price'] = $quantity * $unit;
            }
            return $this->maintenance_job_spare_part_repository->update($maintenance_job, $maintenance_job_spare_part, $data);
        });
    }

    public function deleteMaintenanceJobSparePart(MaintenanceJob $maintenance_job, MaintenanceJobSparePart $maintenance_job_spare_part) : bool
    {
        return $this->maintenance_job_spare_part_repository->delete($maintenance_job, $maintenance_job_spare_part);
    }
}