<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Modules\AdministrativeManagement\Entities\EventReport;
use Modules\HRManagement\Repositories\EventReportRepositoryInterface;
use Modules\AdministrativeManagement\Repositories\Contracts\EventReportInterface;
use Modules\AdministrativeManagement\Transformers\EventReport\EventReportResource;

class EventReportRepository implements EventReportInterface
{
    public function getAllReports($eventId)
    {
        $reports = EventReport::with(['event'])
            ->where('event_id', $eventId)
            ->paginate(10);
        return EventReportResource::collection($reports);
    }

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
