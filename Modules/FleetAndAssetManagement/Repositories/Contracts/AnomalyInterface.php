<?php

namespace Modules\FleetAndAssetManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\FleetAndAssetManagement\Entities\Anomaly;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface AnomalyInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?Anomaly;
    public function findByUuid(string $uuid): ?Anomaly;
    public function create(array $data): Anomaly;
    public function update(Anomaly $anomaly, array $data): Anomaly;
    public function delete(Anomaly $anomaly): bool;
}