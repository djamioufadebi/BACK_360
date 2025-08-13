<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Entities\EventReport;
use Modules\HRManagement\Repositories\EventReportRepositoryInterface;
use Modules\AdministrativeManagement\Repositories\Contracts\EventReportInterface;
use Modules\AdministrativeManagement\Transformers\EventReport\EventReportResource;

class EventReportRepository implements EventReportInterface
{

    public function getAllReports(string $eventUuid)
    {
        $query = EventReport::with(['event'])->where('event_id', $eventUuid);
        $reports = $query->get();
        if ($reports->isEmpty()) {
            Log::warning('Aucune donnée de rapport trouvée pour l\'événement ' . $eventUuid);
        }
        return $reports;
    }

    /*public function getAllReports($request)
    {
        $query = EventReport::with(['event']);

        $reports = customMultipleResearch(
            $query,
            $request->only([
                'q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'
            ]),
            [
                'title', 'description', 'event_id', 'created_by', 'updated_by', 'status', 'report_date'
            ],
            'id'
        );

        if ($reports->isEmpty()) {
            Log::warning('Aucune donnée de rapport trouvée avec les filtres appliqués: ' . json_encode($request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'])));
        }

        return EventReportResource::collection($reports);
    }*/

    public function findReportById($id)
    {
        return EventReport::findOrFail($id);
    }

    public function updateReport($id, array $data)
    {
        $report = $this->findReportById($id);
        $report->update($data);
        return $report;
    }

    public function deleteReport($id)
    {
        $report = $this->findReportById($id);
        $report->delete();
    }
}
