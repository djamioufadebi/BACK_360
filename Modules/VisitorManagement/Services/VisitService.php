<?php

namespace Modules\VisitorManagement\Services;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Entities\AccessLog;
use Modules\VisitorManagement\Entities\AccessZone;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\VisitorManagement\Repositories\Eloquent\VisitRepository;

class VisitService 
{
    public function __construct(protected VisitRepository $visit_repository) {}

    public function all(Request $request)
    {
        return $this->visit_repository->all($request);
    }

    public function findVisitById(int $id): ?Visit
    {
        return $this->visit_repository->findById($id);
    }

    public function createVisit(array $data): Visit
    {
        return $this->visit_repository->create($data);
    }

    public function updateVisit(Visit $visit, array $data): Visit
    {
        return $this->visit_repository->update($visit, $data);
    }

    public function deleteVisit(Visit $visit): bool
    {
        return $this->visit_repository->delete($visit);
    }


    public function checkIn(Visit $visit): Visit
    {
        if ($visit->status !== 'scheduled') {
            throw new \Exception("Cette visite ne peut pas être démarrée.");
        }
        $visit->update([
            'status' => 'checked_in',
            'checkin_time' => now(),
        ]);

        return $visit;
    }

    public function checkOut(Visit $visit): Visit
    {
        if ($visit->status !== 'checked_in') {
            throw new \Exception("Cette visite n'est pas en cours.");
        }
        $visit->update([
            'status' => 'checked_out',
            'checkout_time' => now(),
        ]);
        return $visit;  
    }

    public function issueBadge(Visit $visit): Badge
    {
        if ($visit->badge) {
            throw new \Exception("Un badge a déjà été émis pour cette visite.");
        }
        $badge = Badge::create([
            'badge_code' => Str::uuid(),
            'status' => 'active',
            'assigned_to_visit_id' => $visit->id,
            'issued_at' => now(),
        ]);
        $visit->update([
            'badge_id' => $badge->id,
        ]);
        return $badge;
    }

    public function getAccessZoneById(int $id): ?AccessZone
    {
        $access_zone = AccessZone::where('id', $id)->firstOrFail();
        if (!$access_zone) {
            throw new ModelNotFoundException("Zone d'accès non trouvée.");
        }
        return $access_zone;
    }

    /**
     * Enregistre le passage d'un visiteur dans une zone d'accès.
     *
     */
    public function logAccess(Visit $visit, array $data): AccessLog
    {
        if ($visit->status !== 'checked_in') {
            throw new Exception("Impossible d'enregistrer l'accès : la visite n'est pas en cours.");
        }
        $zone = $this->getAccessZoneById($data['zone_id']);

        $log = AccessLog::create([
            'visit_id' => $visit->id,
            'zone_id' => $zone->id,
            'accessed_at' => now(),
            'authorized_by' => auth()->id(), 
        ]);

        return $log;
    }

    public function export(Request $request): string
    {
        return $this->visit_repository->export($request);
    }

}