<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface EventInterface
{
    public function getAllEvents(Request $request): AnonymousResourceCollection;
    public function createEvent(array $data);
    public function findEventByUuid($uuid);
    public function updateEvent($uuid, array $data);
    public function deleteEvent($uuid);
    public function createReport($eventId, array $data);
}
