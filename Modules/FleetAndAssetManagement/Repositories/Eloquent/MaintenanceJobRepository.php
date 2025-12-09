<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJob;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\MaintenanceJobListResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\MaintenanceJobInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MaintenanceJobRepository implements MaintenanceJobInterface 
{
    use DynamicQueryTrait;

    public function all(Request $request) : AnonymousResourceCollection
    {
        $maintenance_jobs = MaintenanceJob::with(['equipment','technician','maintenancePlan'])
            ->orderByDesc('created_at');

        $searchable = [
        'maintenance_plan_id',
        'title',
        'type',
        'started_at',
        'ended_at',
        'workshop',
        'technician_id',
        'cost',
        'downtime_hours',
        'description',
        'status'];

        $maintenance_jobs->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($maintenance_jobs, $request, $searchable);

        $equipments = $this->applyDynamicPagination($q, $request, $searchable);

        return MaintenanceJobListResource::collection($equipments);
    }

    public function findByUuid(string $uuid): ?MaintenanceJob
    {
        $maintenance_job = MaintenanceJob::with(['equipment','technician','maintenancePlan', 'creator', 'editor'])
            ->where('uuid', $uuid)->first();
        if(!$maintenance_job){
            throw new ModelNotFoundException('Maintenance job not found');
        }
        return $maintenance_job;
    }

    public function findById($id): ?MaintenanceJob
    {
        $maintenance_job = MaintenanceJob::with(['equipment','technician','maintenancePlan', 'creator', 'editor'])
            ->where('id', $id)->first();
        if(!$maintenance_job){
            throw new ModelNotFoundException('Maintenance job not found');
        }
        return $maintenance_job;
    }

    public function create(array $data): MaintenanceJob
    {
        return MaintenanceJob::create($data);
    }

    public function update(MaintenanceJob $job, array $data): MaintenanceJob
    {
        $job->update($data);
        return $job;
    }

    public function delete(MaintenanceJob $job): bool
    {
        return $job->delete();
    }

}