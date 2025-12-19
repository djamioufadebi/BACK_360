<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\PropertiesCategory;

interface PropertiesCategoryInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?PropertiesCategory;
    public function findByUuid(string $uuid): ?PropertiesCategory;
    public function create(array $data): PropertiesCategory;
    public function update(PropertiesCategory $properties_category, array $data): PropertiesCategory;
    public function delete(PropertiesCategory $properties_category): bool;
}