<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Entities\EventReport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\EventRepositoryInterface;
use Modules\AdministrativeManagement\Transformers\Event\EventResource;
use Modules\AdministrativeManagement\Repositories\Contracts\EventInterface;

class EventRepository implements EventInterface
{
    use DynamicQueryTrait;
    public function getAllEvents(Request $request): AnonymousResourceCollection
    {
        $query = Event::with(['recipients.employee', 'host', 'reports']);

        // Définir les colonnes recherchables
        $searchableColumns = [
            'title',
            'description',
            'type',
            'status',
            'location',
            'start_time',
            'end_time',
            'duration_minutes',
            'participants_limit',
            'host_id',
            'event_tags',
            'created_by',
            'updated_by',
            'status',
            'is_started',
            'is_published',
            'is_active',
            'is_archived',
            'archived_by',
            'archived_at'
        ];

        // Appliquer la recherche dynamique
        $query = $this->applyDynamicSearch($query, $request, $searchableColumns);

        // Appliquer la pagination et le tri
        $events = $this->applyDynamicPagination($query, $request, $searchableColumns);

        if ($events->isEmpty()) {
            Log::warning('Aucune donnée d\'événement trouvée avec les filtres appliqués.');
        }

        return EventResource::collection($events);
    }

    public function createEvent(array $data)
    {
        return Event::create($data);
    }

    public function findEventByUuid($uuid)
    {
        return Event::where('uuid', $uuid)->with(['recipients', 'host', 'reports'])->firstOrFail();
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
        $event->delete();
    }

    public function createReport($eventId, array $data)
    {
        return EventReport::create(array_merge(['event_id' => $eventId], $data));
    }

    public function updateReport($eventId, array $data)
    {
        $eventReport = EventReport::where('event_id', $eventId)->firstOrFail();
        $eventReport->update($data);
        return $eventReport;
    }
}
