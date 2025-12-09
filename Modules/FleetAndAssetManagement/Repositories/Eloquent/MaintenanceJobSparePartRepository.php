<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJobSparePart;
use Modules\FleetAndAssetManagement\Repositories\Contracts\MaintenanceJobSparePartInterface;
use Modules\FleetAndAssetManagement\Transformers\MaintenanceJobSparePartListResource;

class MaintenanceJobSparePartRepository implements MaintenanceJobSparePartInterface
{
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $jobs_part = MaintenanceJobSparePart::orderByDesc('created_at');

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

    public function create(array $data): MaintenanceJobSparePart
    {
        return MaintenanceJobSparePart::create($data);
    }

    public function update(MaintenanceJobSparePart $item, array $data): MaintenanceJobSparePart
    {
        $item->update($data);

        return $item;
    }

    public function delete(MaintenanceJobSparePart $item): bool
    {
        return $item->delete();
    }
}
