<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\FileManagement\Services\DocumentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\EventReport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\EventRepositoryInterface;
use Modules\AdministrativeManagement\Transformers\Event\EventResource;
use Modules\AdministrativeManagement\Repositories\Contracts\EventInterface;

class EventRepository implements EventInterface
{
    use DynamicQueryTrait;
    public function __construct(protected DocumentService $document_service) {}
    
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Event::with([ 'host', 'reports', 'recipients', 'document', 'trainer', 'moderator', 'reportWriter', 'creator'])->orderBy('created_at', 'desc');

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

    public function create(array $data): Event
    {
        return DB::transaction(function () use ($data) {
            $event = Event::create($data);
            if (isset($data['document_path']) && $data['document_path']) {
               $this->document_service->createDocument($event, $data['document_path'], 'events_attachments');
            }
            return $event;
        });
    }

    public function findByUuid($uuid): Event
    {
        $event = Event::where('uuid', $uuid)->with(['recipients', 'host', 'reports'])->first();
        if (!$event) {
            throw new ModelNotFoundException('Evenement non trouvé');
        }
        return $event;
    }

    public function update(Event $event, array $data): Event
    {
        return DB::transaction(function () use ($event, $data) {
            $event->update($data);

            $existingDocument = $event->document()->first();
            
            if (isset($data['document_path']) && $data['document_path']) {
                $this->document_service->updateDocument(
                    $existingDocument,  
                    $event,      
                    $data['document_path'],  
                    'events_attachments'  
                );
            } elseif ($existingDocument) {
                $this->document_service->deleteDocument($existingDocument, 'events_attachments');
            }

            return $event;
        });
    }

    public function delete(Event $event): bool
    {
        return DB::transaction(function () use ($event) {
            $event->recipients()->detach();
            
            $event->reports()->each(function ($report) {
                $report->delete();
                if ($report->document()->first()) {
                    $this->document_service->deleteDocument($report->document()->first(), 'events_attachments');
                }
                if ($report->attendance_sheet()->first()) {
                    $this->document_service->deleteDocument($report->attendance_sheet()->first(), 'events_attachments');
                }
            });
            $event->delete();
            return true;
        });
    }

    public function createReport(Event $event, array $data): EventReport
    {
        $reportData = $data;
        $reportData['event_id'] = $event->id;
        $report = EventReport::create($reportData);
        return $report->fresh('event');
    }

    public function updateReport(EventReport $eventReport, array $data): EventReport
    {
        $eventReport->update($data);
        return $eventReport;
    }

    public function attachRecipient(Event $event, array $employeeIds): Event
    {
        $event->recipients()->attach($employeeIds);
        return $event->fresh('recipients');
    }

    public function detachRecipient(Event $event, array $employeeIds): Event
    {
        $event->recipients()->detach($employeeIds);
        return $event->fresh('recipients');
    }
}
