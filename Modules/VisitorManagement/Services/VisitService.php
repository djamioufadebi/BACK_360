<?php

namespace Modules\VisitorManagement\Services;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Entities\AccessLog;
use Modules\VisitorManagement\Entities\AccessZone;
use Modules\VisitorManagement\Enums\AccessLogType;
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
        return DB::transaction(function () use ($data) {
            $visit = $this->visit_repository->create($data);
            //enregistrer plusieurs visites
            if (isset($data['visitor_id']) && !empty($data['visitor_id'])) {
                $this->addVisitors($visit, $data['visitor_id']);
            }
            return $visit;
        });
    }

    public function addVisitors(Visit $visit, array $visitor_id)
    {
        $visit->visitors()->attach($visitor_id);
    }

    public function updateVisit(Visit $visit, array $data): Visit
    {
        return $this->visit_repository->update($visit, $data);
    }

    public function deleteVisit(Visit $visit): bool
    {
        return $this->visit_repository->delete($visit);
    }


    public function checkIn(array $data): Visit
    {

        return DB::transaction(function () use ($data) {

            $visit = $this->visit_repository->findById($data['visit_id']);
            $visit->update([
                'status' => 'checked_in',
                'checkin_time' => now(),
            ]);

            $action_type = AccessLogType::entry;

            //enregistrer le log d'acces
            $this->logAccess($visit, $data, $action_type);

            return $visit;
        });
    }

    public function checkOut(array $data): Visit
    {
        return DB::transaction(function () use ($data) {
            $visit = $this->visit_repository->findById($data['visit_id']);
            $visit->update([
                'status' => 'checked_out',
                'checkout_time' => now()
            ]);

            $action_type = AccessLogType::exit;

            //enregistrer le log d'acces
            $this->logAccess($visit, $data, $action_type);

            return $visit;
        });
    }

    public function issueBadge(Visit $visit): Badge
    {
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
    public function logAccess(Visit $visit, array $data, string $action_type): AccessLog
    {
        $zone = $this->getAccessZoneById($data['zone_id']);

        $log = AccessLog::create([
            'visit_id' => $visit->id,
            'zone_id' => $zone->id,
            'accessed_at' => now(),
            'authorized_by' => auth()->id(),
            'action_type' => $action_type,
        ]);
        return $log;
    }

    public function export(Request $request): string
    {
        return $this->visit_repository->export($request);
    }
}
