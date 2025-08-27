<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Entities\EventReport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

use Illuminate\Database\Eloquent\Collection;

interface EventReportInterface
{
    public function getAllReports(Event $event): AnonymousResourceCollection;
    public function findReportById(int $id): EventReport;
    public function findByEventUuid(string $eventUuid): Collection;
    public function updateReport(int $id, array $data): EventReport;
    public function deleteReport(int $id): bool;
}
