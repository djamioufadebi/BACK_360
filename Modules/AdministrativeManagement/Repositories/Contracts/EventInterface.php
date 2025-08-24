<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Entities\EventReport;

interface EventInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function create(array $data): Event;
    public function findByUuid($uuid): Event;
    public function update(Event $event, array $data): Event;
    public function delete(Event $event): bool;
    public function createReport(Event $event, array $data): EventReport;
}
