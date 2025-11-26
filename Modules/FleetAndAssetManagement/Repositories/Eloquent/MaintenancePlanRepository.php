<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\FleetAndAssetManagement\Entities\MaintenancePlan;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Repositories\Contracts\MaintenancePlanInterface;
use Modules\FleetAndAssetManagement\Transformers\MaintenancePlanResource;

class MaintenancePlanRepository implements MaintenancePlanInterface
{
    use DynamicQueryTrait;
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = MaintenancePlan::with(['equipment', 'creator', 'editor']);

        $searchable = [
            'name', 
        'every_value',
        'every_unit',
        'next_due_km',
        'next_due_hours',
        'next_due_date',
        'last_done_at',
        'last_done_km',
        'last_done_hours',
        'is_active',
    ];

        $query->orderByDesc('created_at');
        
        $q = $this->applyDynamicSearch($query, $request, $searchable);

        return MaintenancePlanResource::collection($this->applyDynamicPagination($q, $request, $searchable));
    }

    public function create(array $data): MaintenancePlan
    {
        return MaintenancePlan::create($data);
    }

    public function update(MaintenancePlan $maintenance_plan, array $data): MaintenancePlan
    {
        $maintenance_plan->update($data);
        return $maintenance_plan->refresh();
    }

    public function delete(MaintenancePlan $maintenance_plan): bool
    {
        return $maintenance_plan->delete();
    }

    public function findById(int $id): ?MaintenancePlan
    {
        
        $maintenancePlan = MaintenancePlan::find($id);
         if(!$maintenancePlan)
        {
            throw new ModelNotFoundException('Plan de maintenance non trouvé');
        }
        return $maintenancePlan;
    }

    public function findByUuid(string $uuid): ?MaintenancePlan
    {
        $maintenancePlan = MaintenancePlan::where('uuid', $uuid)->first();
        if(!$maintenancePlan)
        {
            throw new ModelNotFoundException('Plan de maintenance non trouvé');
        }
        return $maintenancePlan;
    }
}