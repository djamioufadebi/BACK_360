<?php

namespace Modules\AdministrativeManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\EventRepository;

class EventService
{
    protected EventRepository $repository;

    public function __construct(EventRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllEvents(Request $request): AnonymousResourceCollection
    {
        return $this->repository->getAllEvents($request);
    }

    public function createEvent(array $data)
    {
        return $this->repository->createEvent($data);
    }

    public function findEventByUuid($uuid)
    {
        return $this->repository->findEventByUuid($uuid);
    }

    public function updateEvent($uuid, array $data)
    {
        $event = $this->findEventByUuid($uuid);
        $event->update($data);
        return $event;
    }

    public function deleteEvent($uuid)
    {
        $event = $this->findEventByUuid($uuid);
        $event->recipients()->detach(); // Supprime les associations
        $event->delete();
    }

    public function createReport($uuid, array $data)
    {
        $event = $this->findEventByUuid($uuid);
        return $this->repository->createReport($event->id, $data);
    }
}
