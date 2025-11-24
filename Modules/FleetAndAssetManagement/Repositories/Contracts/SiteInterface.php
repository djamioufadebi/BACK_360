<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\FleetAndAssetManagement\Entities\Site;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface SiteInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?Site;
    public function findByUuid(string $uuid): ?Site;
    public function create(array $data): Site;
    public function update(Site $site, array $data): Site;
    public function delete(Site $site): bool;
}