<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Http\Request;
use Modules\AdministrativeManagement\Entities\Event;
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
        $event = $this->repository->createEvent($data);
        if (isset($data['employee_ids']) && !empty($data['employee_ids'])) {
            $this->addParticipants($event, $data['employee_ids']);
        }
        return $event->load('recipients');
    }

    public function findEventByUuid($uuid)
    {
        return $this->repository->findEventByUuid($uuid);
    }

    /**
     * Ajouter des participants à un événement.
     */
    public function addParticipants(Event $event, array $employeeIds)
    {
        // Utilise syncWithoutDetaching pour éviter de supprimer les existants
        $event->recipients()->syncWithoutDetaching($employeeIds);
        return $event->load('recipients');
    }

    /**
     * Supprimer un participant d'un événement.
     */
    public function removeParticipant(Event $event, int $participantId)
    {
        if ($event->recipients()->where('employee_id', $participantId)->exists()) {
            $event->recipients()->detach($participantId);
            return $event->load('recipients');
        }
        throw new Exception('Participant non trouvé.');
    }

    public function updateEvent($uuid, array $data)
    {
        $event = $this->findEventByUuid($uuid);
        $event->update($data);
        if (isset($data['employee_ids']) && !empty($data['employee_ids'])) {
            $this->addParticipants($event, $data['employee_ids']);
        }
        return $event->load('recipients');
    }

    public function deleteEvent($uuid)
    {
        $event = $this->findEventByUuid($uuid);
        $event->recipients()->detach();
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
