<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FleetAndAssetManagement\Entities\Anomaly;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\AnomalyRepository;

class AnomalyService 
{
    public function __construct(protected AnomalyRepository $anomaly_repository) {}

    public function getAllAnomalies(Request $request): AnonymousResourceCollection
    {
        return $this->anomaly_repository->all($request);
    }

    public function createAnomaly(array $payload): Anomaly
    {
        return DB::transaction(function() use ($payload) {
            return $this->anomaly_repository->create($payload);
        });
    }

    public function updateAnomaly(Anomaly $anomaly, array $payload): Anomaly
    {
        return DB::transaction(function() use ($anomaly, $payload){
            return $this->anomaly_repository->update($anomaly, $payload);
        });
    }

    public function deleteAnomaly(Anomaly $anomaly): bool
    {
        return $this->anomaly_repository->delete($anomaly);
    }

    public function findByUuid(string $uuid): ?Anomaly
    {
        return $this->anomaly_repository->findByUuid($uuid);
    }

    public function findById(int $id): ?Anomaly
    {
        return $this->anomaly_repository->findById($id);
    }
}