<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\PropertiesCategory;
use Modules\FleetAndAssetManagement\Http\Requests\StorePropertiesCategoryRequest;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\PropertiesCategoryRepository;

class PropertiesCategoryService 
{
    public function __construct(protected PropertiesCategoryRepository $properties_category_repository)
    {
        
    }
    public function getAll(Request $request): AnonymousResourceCollection
    {
        return $this->properties_category_repository->all($request);
    }

    public function findById($id): PropertiesCategory
    {
        return $this->properties_category_repository->findById($id);
    }

    public function findByUuid(string $uuid): ?PropertiesCategory
    {
        return $this->properties_category_repository->findByUuid($uuid);
    }

    public function createPropertiesCategory(array $data): PropertiesCategory
    {
        return $this->properties_category_repository->create($data);
    }

    public function updatePropertiesCategory(PropertiesCategory $properties_category, array $data): PropertiesCategory
    {
        return $this->properties_category_repository->update($properties_category, $data);
    }

    public function deletePropertiesCategory(PropertiesCategory $properties_category): bool
    {
        return $this->properties_category_repository->delete($properties_category);
    }

    public function getEquipments(PropertiesCategory $properties_category): AnonymousResourceCollection
    {
        return $this->properties_category_repository->getEquipments($properties_category);
    }

    public function activate(PropertiesCategory $properties_category): PropertiesCategory
    {
        return $this->properties_category_repository->activate($properties_category);
    }


}