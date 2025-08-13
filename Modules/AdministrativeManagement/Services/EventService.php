<?php

namespace Modules\AdministrativeManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\EventRepository;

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

    public function publishEvent($uuid)
    {
        $event = $this->findEventByUuid($uuid);
        $event->update([
            'published_by' => auth()->id(),
            'start_time' => now(),
            'status' => 'published'
        ]);
        return $event;
    }

    public function disableEvent($uuid)
    {
        $event = $this->findEventByUuid($uuid);
        $event->update([
            'is_active' => false,
            'status' => 'disabled'
        ]);
        return $event;
    }

    public function completeEvent($uuid)
    {
        $event = $this->findEventByUuid($uuid);
        $event->update(['status' => 'completed']);
        return $event;
    }

}
