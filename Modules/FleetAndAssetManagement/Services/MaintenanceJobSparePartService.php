<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function getAll(Request $request) : AnonymousResourceCollection
    {
        return $this->maintenance_job_spare_part_repository->all($request);
    }

    public function findById(int $id) : ?MaintenanceJobSparePart
    {
        return $this->maintenance_job_spare_part_repository->findById($id);
    }

    public function findByUuid(string $uuid) : ?MaintenanceJobSparePart
    {
        return $this->maintenance_job_spare_part_repository->findByUuid($uuid);
    }

    public function create(array $data) : MaintenanceJobSparePart
    {
        return DB::transaction(function() use ($data) {

            $data['total_price'] = $data['quantity'] * $data['unit_price'];
            $item = $this->maintenance_job_spare_part_repository->create($data);
            // mettre à jour coût du job
            $job = $this->maintenance_job_repository->findById($data['maintenance_job_id']);
            $job->cost = ($job->cost ?? 0) + $data['total_price'];
            $job->save();

            return $item;
        });
    }

    public function update(MaintenanceJobSparePart $maintenance_job_spare_part, array $data) : MaintenanceJobSparePart
    {
        return DB::transaction(function() use ($maintenance_job_spare_part, $data) {

            if (isset($data['quantity']) || isset($data['unit_price'])) {
                $quantity = $data['quantity'] ?? $maintenance_job_spare_part->quantity;
                $unit = $data['unit_price'] ?? $maintenance_job_spare_part->unit_price;
                $data['total_price'] = $quantity * $unit;
            }
            return $this->maintenance_job_spare_part_repository->update($maintenance_job_spare_part, $data);
        });
    }

    public function delete(MaintenanceJobSparePart $maintenance_job_spare_part) : bool
    {
        return $this->maintenance_job_spare_part_repository->delete($maintenance_job_spare_part);
    }
}