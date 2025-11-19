<?php

namespace Modules\ClientManagement\Services;

use Illuminate\Http\Request;
use Modules\ClientManagement\Entities\Prospecting;
use Modules\ClientManagement\Repositories\Eloquent\ProspectingRepository;

class ProspectingService 
{
    public function __construct(protected ProspectingRepository $prospecting_repository) {}

    public function getAllProspectings(Request $request)
    {
        return $this->prospecting_repository->getAll($request);
    }

    public function getProspectingByUuid($uuid): Prospecting
    {
        return $this->prospecting_repository->findByUuid($uuid);
    }

    public function getProspectingById($id): Prospecting
    {
        return $this->prospecting_repository->findById($id);
    }

    public function createProspecting($data): Prospecting
    {
        return $this->prospecting_repository->create($data);
    }

    public function updateProspecting($prospecting, $data): Prospecting
    {
        return $this->prospecting_repository->update($prospecting, $data);
    }

    public function deleteProspecting(Prospecting $prospecting): bool
    {
        return $this->prospecting_repository->delete($prospecting);
    }
}