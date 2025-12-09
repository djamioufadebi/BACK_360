<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJob;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJobSparePart;
use Modules\FleetAndAssetManagement\Transformers\MaintenanceJobSparePartListResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\MaintenanceJobSparePartInterface;

class MaintenanceJobSparePartRepository implements MaintenanceJobSparePartInterface
{
    use DynamicQueryTrait;

    public function all(MaintenanceJob $maintenance_job, Request $request): AnonymousResourceCollection
    {
        $jobs_part = MaintenanceJobSparePart::where('maintenance_job_id', $maintenance_job->id)->orderByDesc('created_at');

        $searchable = [
            'maintenance_job_id',
            'spare_part_id',
            'description',
            'quantity',
            'unit_price',
            'total_price',
            'is_active',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at',
        ];

        $q = $this->applyDynamicSearch($jobs_part, $request, $searchable);

        $equipments = $this->applyDynamicPagination($q, $request, $searchable);

        return MaintenanceJobSparePartListResource::collection($equipments);
    }

    public function findById(int $id): ?MaintenanceJobSparePart
    {
        $maintenance_job_spare_part = MaintenanceJobSparePart::with(['spare_part', 'maintenance_job', 'creator', 'editor'])
            ->where('id', $id)->first();
        if (! $maintenance_job_spare_part) {
            throw new ModelNotFoundException('Maintenance job spare part not found');
        }

        return $maintenance_job_spare_part;
    }

    public function findByUuid(string $uuid): ?MaintenanceJobSparePart
    {
        $maintenance_job_spare_part = MaintenanceJobSparePart::with(['spare_part', 'maintenance_job', 'creator', 'editor'])
            ->where('uuid', $uuid)->first();
        if (! $maintenance_job_spare_part) {
            throw new ModelNotFoundException('Maintenance job spare part not found');
        }

        return $maintenance_job_spare_part;
    }

    public function create(MaintenanceJob $maintenance_job, array $data): MaintenanceJobSparePart
    {
        $data['maintenance_job_id'] = $maintenance_job->id;

        $maintenance_job_spare_part = MaintenanceJobSparePart::create($data);

        return $maintenance_job_spare_part;
    }

    public function update(MaintenanceJob $maintenance_job, MaintenanceJobSparePart $maintenance_job_spare_part, array $data): MaintenanceJobSparePart
    {
        $data['maintenance_job_id'] = $maintenance_job->id;
        $maintenance_job_spare_part->update($data);

        return $maintenance_job_spare_part;
    }

    public function delete(MaintenanceJob $maintenance_job, MaintenanceJobSparePart $maintenance_job_spare_part): bool
    {
        return $maintenance_job_spare_part->delete();
    }
}
