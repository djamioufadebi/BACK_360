<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\FleetAndAssetManagement\Entities\SparePart;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface SparePartInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?SparePart;
    public function findByUuid(string $uuid): ?SparePart;
    public function create(array $data): SparePart;
    public function update(SparePart $spare_part, array $data): SparePart;
    public function delete(SparePart $spare_part): bool;
}