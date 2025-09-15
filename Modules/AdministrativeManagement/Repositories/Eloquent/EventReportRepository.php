<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\FileManagement\Services\DocumentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\EventReport;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\EventReportRepositoryInterface;
use Modules\AdministrativeManagement\Repositories\Contracts\EventReportInterface;
use Modules\AdministrativeManagement\Transformers\EventReport\EventReportResource;

class EventReportRepository implements EventReportInterface
{
    public function __construct(protected DocumentService $document_service) {}
    
    public function getAllReports(Event $event): AnonymousResourceCollection
    {
        $query = EventReport::with(['event'])
            ->where('event_id', $event->id) 
            ->orderBy('created_at', 'desc');

        $reports = $query->paginate(request()->input('per_page', 10));
        if ($reports->isEmpty()) {
            Log::warning('Aucune donnée de rapport trouvée pour l\'événement ' . $event->uuid);
        }
        return EventReportResource::collection($reports);
    }

    public function findReportById(int $id): EventReport
    {
        $report = EventReport::findOrFail($id);
        if (!$report) {
            throw new ModelNotFoundException('Rapport non trouvé.');
        }
        return $report;
    }

    public function findReportByUuid(string $uuid): EventReport
    {
        $report = EventReport::where('uuid', $uuid)->first();
        if (!$report) {
            throw new ModelNotFoundException('Rapport non trouvé.');
        }
        return $report;
    }

    public function findByEventUuid(string $eventUuid): Collection
    {
        $reports = EventReport::where('event_id', function ($query) use ($eventUuid) {
            $query->select('id')->from('events')->where('uuid', $eventUuid)->limit(1);
        })->get();

        if ($reports->isEmpty()) {
            throw new ModelNotFoundException('Aucun rapport trouvé pour cet événement.');
        }
        return $reports;
    }

    public function create(array $data): EventReport
    {
        return DB::transaction(function () use ($data) {
            $report = EventReport::create($data);
            if (isset($data['document_path']) && $data['document_path']) {
               $this->document_service->createDocument($report, $data['document_path'], 'event_reports_attachments');
            }
            if (isset($data['attendance_sheet']) && $data['attendance_sheet']) {
               $this->document_service->createDocument($report, $data['attendance_sheet'], 'event_reports_attachments');
            }
            return $report;
        });
    }

    public function update(EventReport $report, array $data): EventReport
    {
        return DB::transaction(function () use ($report, $data) {
            $report->update($data);
            //attendance_sheet et document_path
            $existingDocument = $report->document()->first();
            $existingAttendanceSheet = $report->attendance_sheet()->first();
            
            // Handle document update/delete
            if (isset($data['document_path']) && $data['document_path']) {
                $this->document_service->updateDocument(
                    $existingDocument,
                    $report,
                    $data['document_path'],
                    'event_reports_attachments'
                );
            } elseif ($existingDocument) {
                $this->document_service->deleteDocument($existingDocument, 'event_reports_attachments');
            }
            
            // Handle attendance sheet update/delete
            if (isset($data['attendance_sheet']) && $data['attendance_sheet']) {
                $this->document_service->updateDocument(
                    $existingAttendanceSheet,
                    $report,
                    $data['attendance_sheet'],
                    'event_reports_attachments'
                );
            } elseif ($existingAttendanceSheet) {
                $this->document_service->deleteDocument($existingAttendanceSheet, 'event_reports_attachments');
            }
            return $report->fresh(); 
        });
    }

    public function delete(EventReport $report): bool
    {
        return DB::transaction(function () use ($report) {
            $report->delete();
            if ($report->document()->first()) {
                $this->document_service->deleteDocument($report->document()->first(), 'event_reports_attachments');
            }
            if ($report->attendance_sheet()->first()) {
                $this->document_service->deleteDocument($report->attendance_sheet()->first(), 'event_reports_attachments');
            }
            return true;
        });
    }
}
