<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\Site;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\SiteRepository;

class SiteService 
{
    public function __construct(protected SiteRepository $site_repository) {}
    
    public function getAll(Request $request) : AnonymousResourceCollection
    {
        return $this->site_repository->all($request);
    }

    public function findById(int $id): ?Site
    {
        return $this->site_repository->findById($id);
    }

    public function findByUuid(string $uuid): ?Site
    {
        return $this->site_repository->findByUuid($uuid);
    }

    public function createSite(array $data): Site
    {
        return $this->site_repository->create($data);
    }

    public function updateSite(Site $site, array $data): Site
    {
        return $this->site_repository->update($site, $data);
    }

    public function deleteSite(Site $site): bool
    {
        return $this->site_repository->delete($site);
    }

    public function getEquipments(Site $site): AnonymousResourceCollection
    {
        return $this->site_repository->getEquipments($site);
    }

    public function activate(Site $site): Site
    {
        return $this->site_repository->activate($site);
    }
}