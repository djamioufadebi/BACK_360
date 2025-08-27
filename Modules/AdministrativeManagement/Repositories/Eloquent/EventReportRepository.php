<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Entities\EventReport;
use Modules\HRManagement\Repositories\EventReportRepositoryInterface;
use Modules\AdministrativeManagement\Repositories\Contracts\EventReportInterface;
use Modules\AdministrativeManagement\Transformers\EventReport\EventReportResource;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Exception;

class EventReportRepository implements EventReportInterface
{

    public function getAllReports(Event $event): AnonymousResourceCollection
    {
        $query = EventReport::with(['event'])->where('event_uuid', $event->uuid);
        $reports = $query->get();
        if ($reports->isEmpty()) {
            Log::warning('Aucune donnée de rapport trouvée pour l\'événement ' . $event->uuid);
        }
        return EventReportResource::collection($reports);
    }

    public function findReportById(int $id): EventReport
    {
        return EventReport::findOrFail($id);
    }

    public function findByEventUuid(string $eventUuid): Collection
    {
        $query = EventReport::with(['event'])->where('event_uuid', $eventUuid);
        $reports = $query->get();
        if ($reports->isEmpty()) {
            Log::warning('Aucune donnée de rapport trouvée pour l\'événement ' . $eventUuid);
        }
        return $reports;
    }

    public function updateReport(int $id, array $data): EventReport
    {
        $report = EventReport::findOrFail($id);
        $report->update($data);
        return $report;
    }

    public function deleteReport(int $id): bool
    {
        $report = EventReport::findOrFail($id);
        return $report->delete();
    }
}
