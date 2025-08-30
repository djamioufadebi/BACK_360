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
    public function findReportByUuid(string $uuid): EventReport;
    public function create(array $data): EventReport;
    public function update(EventReport $report, array $data): EventReport;
    public function delete(EventReport $report): bool;
}
