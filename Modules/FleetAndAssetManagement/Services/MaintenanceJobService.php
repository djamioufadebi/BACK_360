<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Support\Facades\DB;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJob;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\MaintenanceJobRepository;

class MaintenanceJobService 
{
    public function __construct(
        protected MaintenanceJobRepository $maintenance_job_repository
    ) {}

    public function getAll($request)
    {
        return $this->maintenance_job_repository->all($request);
    }

    public function findByUuid($uuid): ?MaintenanceJob
    {
        return $this->maintenance_job_repository->findByUuid($uuid);
    }

    public function createMaintenanceJob(array $data): MaintenanceJob
    {
        return DB::transaction(function() use ($data) {

            // statut par défaut si non fourni
            $data['status'] = $data['status'] ?? 'planned';

            $job = $this->maintenance_job_repository->create($data);

            return $job;
        });
    }

    public function updateMaintenanceJob(MaintenanceJob $job, array $data)
    {
        return DB::transaction(function() use ($job, $data) {

            // auto-calcul du downtime si ended_at fourni
            if (!empty($data['ended_at']) && !empty($job->started_at)) {
                $data['downtime_hours'] = $job->started_at->diffInHours($data['ended_at']);
            }

            return $this->maintenance_job_repository->update($job, $data);
        });
    }

    public function deleteMaintenanceJob(MaintenanceJob $job): bool
    {
        return $this->maintenance_job_repository->delete($job);
    }
}