<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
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
        $user = Auth::user();
        $userId = $user->id;
        $employee = $user->target;
        $employeeId = $employee?->id;

        // Admin global → voit absolument tout
        $canViewAll = $user->hasPermissionTo('view_all_events');

        $query = Event::query()
            ->with([
                'host',
                'trainer',
                'moderator',
                'reporter',
                'recipients',
                'document',
                'creator',
            ])
            ->select('events.*')
            ->orderBy('start_time', 'desc')
            ->orderBy('created_at', 'desc');

        if (!$canViewAll) {
            $query->where(function ($q) use ($employeeId, $userId) {
                // Je suis destinataire + l'événement est publié → condition principale
                if ($employeeId) {
                    $q->where(function ($sub) use ($employeeId) {
                        $sub->whereHas('recipients', fn($r) => $r->where('employee_id', $employeeId))
                            ->where('is_published', true);
                    });
                }

                // j’ai créé l’événement → je vois même en brouillon
                $q->orWhere('created_by', $userId);

                // 3. OU : je suis impliqué comme rôle clé → je vois même en brouillon
                if ($employeeId) {
                    $q->orWhere('host_id', $employeeId)
                        ->orWhere('trainer_id', $employeeId)
                        ->orWhere('moderator_id', $employeeId)
                        ->orWhere('report_writer_id', $employeeId);
                }
            });
        }

        // Recherche
        $searchableColumns = [
            'title',
            'description',
            'type',
            'status',
            'location',
            'theme',
            'venue_details',
            'event_tags',
            'start_time',
            'end_time'
        ];

        $query = $this->applyDynamicSearch($query, $request, $searchableColumns);
        $events = $this->applyDynamicPagination($query, $request, $searchableColumns);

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
