<?php

namespace Modules\VisitorManagement\Repositories\Contracts;

use Modules\VisitorManagement\Entities\AccessZone;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface AccessZoneInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?AccessZone;
    public function findByUuid(string $uuid): ?AccessZone;
    public function create(array $data): AccessZone;
    public function update(AccessZone $accessZone, array $data): AccessZone;
    public function delete(AccessZone $accessZone): bool;
}
