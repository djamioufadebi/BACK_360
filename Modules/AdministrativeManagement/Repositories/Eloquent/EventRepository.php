<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Entities\EventReport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\EventRepositoryInterface;
use Modules\AdministrativeManagement\Transformers\Event\EventResource;
use Modules\AdministrativeManagement\Repositories\Contracts\EventInterface;

class EventRepository implements EventInterface
{
    public function getAllEvents(Request $request): AnonymousResourceCollection
    {
        $query = Event::with(['recipients.employee', 'host', 'reports']);

        // Recherche personnalisée
        $searchFields = ['title', 'description', 'location', 'status', 'type', 'uuid', 'created_by', 'updated_by'];
        $searchTerm = $request->input('q');
        if ($searchTerm) {
            $query->where(function ($q) use ($searchFields, $searchTerm) {
                foreach ($searchFields as $field) {
                    $q->orWhere($field, 'LIKE', "%{$searchTerm}%");
                }
            });
        }

        // Filtres
        if ($request->has('filter_by_id')) {
            $query->where('id', $request->input('filter_by_id'));
        }

        // Tri
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->input('per_page', 10);
        $events = $query->with(['recipients.employee', 'host'])->paginate($perPage);

        if ($events->isEmpty()) {
            Log::warning('Aucune donnée d\'événement trouvée avec les filtres appliqués: ' . json_encode($request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'])));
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
}
