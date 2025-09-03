<?php

namespace Modules\VisitorManagement\Services;

use Illuminate\Http\Request;

use Modules\VisitorManagement\Entities\AccessZone;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VisitorManagement\Repositories\Eloquent\AccessZonesRepository;

class AccessZoneService
{
    public function __construct(protected AccessZonesRepository $access_zone_repository) {}

    public function getAll(Request $request)
    {
        return $this->access_zone_repository->all($request);
    }

    public function createZone(array $data)
    {

        return $this->access_zone_repository->create($data);
    }

    public function updateZone(AccessZone $access_zone, array $data)
    {
        return $this->access_zone_repository->update($access_zone, $data);
    }

    public function deleteZone(AccessZone $access_zone)
    {
        return $this->access_zone_repository->delete($access_zone);
    }

    public function findZoneById(int $id)
    {
        $access_zone = $this->access_zone_repository->findById($id);
        if (!$access_zone) {
            throw new ModelNotFoundException('Zone d\'accès non trouvée');
        }
        return $access_zone;
    }

    public function findZoneByUuid(string $uuid)
    {
        $access_zone = $this->access_zone_repository->findByUuid($uuid);
        if (!$access_zone) {
            throw new ModelNotFoundException('Zone d\'accès non trouvée');
        }
        return $access_zone;
    }

    public function disableZone(AccessZone $access_zone)
    {
        return $this->access_zone_repository->disable($access_zone);
    }
}