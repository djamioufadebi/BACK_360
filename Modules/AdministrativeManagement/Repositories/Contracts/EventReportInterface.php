<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

interface EventReportInterface
{
    public function getAllReports(string $eventUuid);
    public function findReportById($id);
    public function updateReport($id, array $data);
    public function deleteReport($id);
}
