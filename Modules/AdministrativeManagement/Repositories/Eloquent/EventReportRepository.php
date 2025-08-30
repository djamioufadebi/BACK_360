<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\Event;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\EventReport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\EventReportRepositoryInterface;
use Modules\AdministrativeManagement\Repositories\Contracts\EventReportInterface;
use Modules\AdministrativeManagement\Transformers\EventReport\EventReportResource;

class EventReportRepository implements EventReportInterface
{
    public function getAllReports(Event $event): AnonymousResourceCollection
    {
        $query = EventReport::with(['event'])
            ->where('event_id', $event->id) 
            ->orderBy('created_at', 'desc');

        $reports = $query->paginate(request()->input('per_page', 10));
        if ($reports->isEmpty()) {
            Log::warning('Aucune donnée de rapport trouvée pour l\'événement ' . $event->uuid);
        }
        return EventReportResource::collection($reports);
    }

    public function findReportById(int $id): EventReport
    {
        $report = EventReport::findOrFail($id);
        if (!$report) {
            throw new ModelNotFoundException('Rapport non trouvé.');
        }
        return $report;
    }

    public function findReportByUuid(string $uuid): EventReport
    {
        $report = EventReport::where('uuid', $uuid)->first();
        if (!$report) {
            throw new ModelNotFoundException('Rapport non trouvé.');
        }
        return $report;
    }

    public function findByEventUuid(string $eventUuid): Collection
    {
        $reports = EventReport::where('event_id', function ($query) use ($eventUuid) {
            $query->select('id')->from('events')->where('uuid', $eventUuid)->limit(1);
        })->get();

        if ($reports->isEmpty()) {
            throw new ModelNotFoundException('Aucun rapport trouvé pour cet événement.');
        }
        return $reports;
    }

    public function create(array $data): EventReport
    {
        return EventReport::create($data);
    }

    public function update(EventReport $report, array $data): EventReport
    {
        $report->update($data);
        return $report->fresh(); 
    }

    public function delete(EventReport $report): bool
    {
        return $report->delete();
    }
}
