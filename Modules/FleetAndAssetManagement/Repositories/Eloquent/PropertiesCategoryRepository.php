<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\PropertiesCategory;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentTypeResource;
use Modules\FleetAndAssetManagement\Transformers\PropertiesCategoryResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\PropertiesCategoryInterface;

class PropertiesCategoryRepository implements PropertiesCategoryInterface
{
     use DynamicQueryTrait;
    public function all(Request $request): AnonymousResourceCollection
    {
        $properties_categories = PropertiesCategory::with(['creator', 'editor', 'parent', 'equipmentTypes'])
        ->where('is_active', true)
        ->whereNotNull('parent_id');

        $searchable = [
            'name',
            'code',
            'description',
            'type',
            'parent_id',
            'status',
            'is_active',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ];

        $properties_categories->orderByDesc('created_at');
        $properties_categories = $this->applyDynamicSearch($properties_categories, $request, $searchable);

        $properties_categories = $this->applyDynamicPagination($properties_categories, $request, $searchable);
        return PropertiesCategoryResource::collection($properties_categories);
    }

    public function findById(int $id): ?PropertiesCategory
    {
        return PropertiesCategory::with(['creator', 'editor', 'parent', 'equipmentTypes'])->find($id);
    }

    public function findByUuid(string $uuid): ?PropertiesCategory
    {
        return PropertiesCategory::with(['creator', 'editor', 'parent', 'equipmentTypes'])->where('uuid', $uuid)->first();
    }

    public function create(array $data): PropertiesCategory
    {
        return PropertiesCategory::create($data);
    }

    public function update(PropertiesCategory $properties_category, array $data): PropertiesCategory
    {
        $properties_category->update($data);
        return $properties_category;
    }

    public function delete(PropertiesCategory $properties_category): bool
    {
        $properties_category->delete();
        return true;
    }

    public function getEquipments(PropertiesCategory $properties_category): AnonymousResourceCollection
    {
        $equipments = $properties_category->equipmentTypes;
        return EquipmentTypeResource::collection($equipments);
    }

    public function activate(PropertiesCategory $properties_category): PropertiesCategory
    {
        $properties_category->is_active = !$properties_category->is_active;
        $properties_category->save();
        return $properties_category;
    }
}