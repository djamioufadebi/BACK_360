<?php

namespace Modules\VisitorManagement\Services;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Entities\AccessLog;
use Modules\VisitorManagement\Enums\AccessLogType;
use Modules\VisitorManagement\Repositories\Eloquent\VisitRepository;
use Modules\VisitorManagement\Repositories\Eloquent\AccessLogRepository;
use Modules\VisitorManagement\Repositories\Eloquent\AccessZonesRepository;

class AccessLogService 
{
    public function __construct(protected AccessLogRepository $access_log_repository, protected VisitRepository $visit_repository, protected AccessZonesRepository $access_zone_repository)
    { }

    public function all(Request $request)
    {
        return $this->access_log_repository->all($request);
    }

    public function findById(int $id)
    {
        return $this->access_log_repository->findById($id);
    }

    public function findByUuid(string $uuid)
    {
        return $this->access_log_repository->findByUuid($uuid);
    }

    public function create(array $data)
    {
        return $this->access_log_repository->create($data);
    }

    public function update(AccessLog $access_log, array $data)
    {
        return $this->access_log_repository->update($access_log, $data);
    }

    public function delete(AccessLog $access_log)
    {
        return $this->access_log_repository->delete($access_log);
    }

    public function disable(AccessLog $access_log)
    {
        return $this->access_log_repository->disable($access_log);
    }

    public function checkIn(array $data)
    {
        return DB::transaction(function () use ($data) {

            $visit = $this->visit_repository->findById($data['visit_id']);
            $visit->update([
                'status' => 'checked_in',
                'checkin_time' => now(),
            ]);

            $action_type = AccessLogType::entry;
            $status = 'checked_in';

            //enregistrer le log d'acces
            $log = $this->logAccess($visit, $data, $action_type, $status);

            return $log->loadMissing(['visit', 'zone', 'authorizedBy', 'creator', 'editor']);
        });
    }

    public function checkOut(array $data)
    {
        return DB::transaction(function () use ($data) {
            $visit = $this->visit_repository->findById($data['visit_id']);
            $visit->update([
                'status' => 'checked_out',
                'checkout_time' => now()
            ]);
            $action_type = AccessLogType::exit;
            $status = 'checked_out';
            //enregistrer le log d'acces
            $log = $this->logAccess($visit, $data, $action_type, $status);
            return $log->loadMissing(['visit', 'zone', 'authorizedBy', 'creator', 'editor']);
        });
    }

    /**
     * Enregistre le passage d'un visiteur dans une zone d'accès.
     *
     */
    public function logAccess(Visit $visit, array $data, string $action_type, string $status)
    {
        $zone = $this->access_zone_repository->findById($data['zone_id']);

        $log = AccessLog::create([
            'visit_id' => $visit->id,
            'zone_id' => $zone->id,
            'accessed_at' => now(),
            'action_type' => $action_type,
            'status' => $status,
        ]);
        return $log->loadMissing(['visit', 'zone', 'authorizedBy', 'creator', 'editor']);
    }
}