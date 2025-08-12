<?php

namespace Modules\AdministrativeManagement\Services;

use Modules\AdministrativeManagement\Repositories\Eloquent\EventReportRepository;

class EventReportService
{
    protected EventReportRepository $repository;

    public function __construct(EventReportRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllReports($eventId)
    {
        return $this->repository->getAllReports($eventId);
    }

    public function findReportById($id)
    {
        return $this->repository->findReportById($id);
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
