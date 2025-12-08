<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Entities\Event;
use Modules\AdministrativeManagement\Entities\EventReport;

use Modules\AdministrativeManagement\Services\EventReportService;
use Modules\AdministrativeManagement\Transformers\EventReport\EventReportResource;
use Modules\AdministrativeManagement\Http\Requests\EventReport\StoreEventReportRequest;
use Modules\AdministrativeManagement\Http\Requests\EventReport\UpdateEventReportRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Modules\AdministrativeManagement\Enums\EventType;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;

class EventReportController extends Controller
{
    protected EventReportService $service;

    public function __construct(EventReportService $service)
    {
        $this->service = $service;
    }

    /**
     * @group Administration - Événements
     * @subgroup Gestion des rapports
     *
     * Obtenir tous les rapports d'un événement
     *
     * Récupère la liste paginée des rapports pour un événement spécifique.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @queryParam per_page int Nombre d'éléments par page. Valeur par défaut: 10. Exemple: 15
     * @queryParam sort_by string Champ de tri. Valeurs possibles: created_at, updated_at. Par défaut: created_at
     * @queryParam sort_order string Ordre de tri. Valeurs possibles: asc, desc. Par défaut: desc
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Liste des rapports",
     *   "data": {
     *     "data": [
     *       {
     *         "id": 1,
     *         "event_id": 1,
     *         "summary": "Réunion productive",
     *         "agenda_items": ["Point 1", "Point 2"],
     *         "decisions": ["Décision 1"],
     *         "participants_list": [1, 2],
     *         "satisfaction_rating": 4,
     *         "feedback_summary": "Retours positifs",
     *         "follow_up_actions": ["Action 1"],
     *         "tags": ["projet"],
     *         "document_path": "/uploads/report.pdf",
     *         "attendance_sheet": "/uploads/attendance.pdf",
     *         "created_by": 1,
     *         "created_at": "2025-08-12T09:10:00Z",
     *         "updated_at": "2025-08-12T09:10:00Z"
     *       }
     *     ],
     *     "links": {
     *       "first": "http://your-app.test/api/events/550e8400-e29b-41d4-a716-446655440000/reports?page=1",
     *       "last": "http://your-app.test/api/events/550e8400-e29b-41d4-a716-446655440000/reports?page=1",
     *       "prev": null,
     *       "next": null
     *     },
     *     "meta": {
     *       "current_page": 1,
     *       "from": 1,
     *       "last_page": 1,
     *       "path": "http://your-app.test/api/events/550e8400-e29b-41d4-a716-446655440000/reports",
     *       "per_page": 10,
     *       "to": 1,
     *       "total": 1
     *     }
     *   }
     * }
     * @response 401 {
     *   "success": false,
     *   "message": "Non autorisé."
     * }
     */
    public function index(Request $request, Event $event)
    {
        $reports = $this->service->getAllReports($event);
        return successResponse('Liste des rapports', $reports);
    }


    /**
     * @group Administration - Événements
     * @subgroup Gestion des rapports
     *
     * Créer un rapport pour un événement
     *
     * Crée un nouveau rapport pour un événement spécifique.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam summary string required Résumé. Exemple: Réunion productive
     * @bodyParam agenda_items json required Points de l'ordre du jour. Exemple: ["Point 1", "Point 2"]
     * @bodyParam decisions json required Décisions. Exemple: ["Décision 1"]
     * @bodyParam participants_uuid json required Liste des participants. Exemple: ["550e8400-e29b-41d4-a716-446655440000", "550e8400-e29b-41d4-a716-446655440001"]
     * @bodyParam satisfaction_rating int nullable Note de satisfaction (1-5). Exemple: 4
     * @bodyParam feedback_summary string nullable Résumé des retours. Exemple: Retours positifs
     * @bodyParam follow_up_actions json nullable Actions à suivre. Exemple: ["Action 1"]
     * @bodyParam tags json nullable Tags. Exemple: ["projet"]
     * @bodyParam document_path string nullable Chemin du document. Exemple: /uploads/report.pdf
     * @bodyParam attendance_sheet string nullable Feuille de présence. Exemple: /uploads/attendance.pdf
     * @bodyParam created_by int required ID de l'utilisateur créateur. Exemple: 1
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Rapport créé avec succès",
     *   "data": {
     *     "id": 1,
     *     "event_id": 1,
     *     "summary": "Réunion productive",
     *     "agenda_items": ["Point 1", "Point 2"],
     *     "decisions": ["Décision 1"],
     *     "participants_list": [1, 2],
     *     "satisfaction_rating": 4,
     *     "feedback_summary": "Retours positifs",
     *     "follow_up_actions": ["Action 1"],
     *     "tags": ["projet"],
     *     "document_path": "/uploads/report.pdf",
     *     "attendance_sheet": "/uploads/attendance.pdf",
     *     "created_by": 1,
     *     "created_at": "2025-08-12T09:10:00Z",
     *     "updated_at": "2025-08-12T09:10:00Z"
     *   }
     * }
     * @response 422 {
     *   "success": false,
     *   "message": "Les données fournies ne sont pas valides.",
     *   "errors": {
     *     "summary": ["Le champ résumé est requis."]
     *   }
     * }
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue."
     * }
     */
    public function store(StoreEventReportRequest $request, Event $event)
    {
        $report = $this->service->createReport($event, $request->validated());
        return createdResponse('Rapport créé avec succès', new EventReportResource($report));
    }

    /**
     * @group Administration - Événements
     * @subgroup Gestion des rapports
     *
     * Afficher un rapport
     *
     * Récupère les détails d'un rapport spécifique par son ID.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam report int required L'ID du rapport. Exemple: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Détails du rapport",
     *   "data": {
     *     "id": 1,
     *     "event_id": 1,
     *     "summary": "Réunion productive",
     *     "agenda_items": ["Point 1", "Point 2", "Point 3"],
     *     "decisions": ["Décision 1"],
     *     "participants_uuid": ["550e8400-e29b-41d4-a716-446655440000", "550e8400-e29b-41d4-a716-446655440001"],
     *     "satisfaction_rating": 4,
     *     "feedback_summary": "Retours positifs sur la réunion organisée ",
     *     "follow_up_actions": ["Action 1", "Action 2", "Action 3" ],
     *     "tags": ["projet"],
     *     "document_path": "/uploads/report.pdf",
     *     "attendance_sheet": "/uploads/attendance.pdf",
     *     "created_by": 1,
     *     "created_at": "2025-08-12T09:10:00Z",
     *     "updated_at": "2025-08-12T09:10:00Z"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Rapport non trouvé."
     * }
     */
    public function show(Event $event, EventReport $report): Response
    {
        $report = $this->service->findReportByUuid($report->uuid);
        if ($report->event_id != $event->id) {
            return notFoundResponse('Rapport non trouvé.');
        }
        return successResponse('Détails du rapport', new EventReportResource($report));
    }

    /**
     * @group Administration - Événements
     * @subgroup Gestion des rapports
     *
     * Mettre à jour un rapport
     *
     * Met à jour les informations d'un rapport existant par son ID.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam report int required L'ID du rapport. Exemple: 1
     * @bodyParam summary string nullable Nouveau résumé. Exemple: Réunion productive v2
     * @bodyParam agenda_items json nullable Nouveaux points de l'ordre du jour. Exemple: ["Point 1", "Point 3"]
     * @bodyParam decisions json nullable Nouvelles décisions. Exemple: ["Décision 2"]
     * @bodyParam participants_uuid json nullable Nouvelle liste des participants. Exemple: ["550e8400-e29b-41d4-a716-446655440000", "550e8400-e29b-41d4-a716-446655440001"]
     * @bodyParam satisfaction_rating int nullable Nouvelle note de satisfaction (1-5). Exemple: 5
     * @bodyParam feedback_summary string nullable Nouveau résumé des retours. Exemple: Retours très positifs
     * @bodyParam follow_up_actions json nullable Nouvelles actions à suivre. Exemple: ["Action 2", "Action 3"]
     * 
     * @bodyParam tags json nullable Nouveaux tags. Exemple: ["projet", "urgence"]
     * @bodyParam document_path string nullable Nouveau chemin du document. Exemple: /uploads/report_v2.pdf
     * @bodyParam attendance_sheet string nullable Nouvelle feuille de présence. Exemple: /uploads/attendance_v2.pdf
     * @bodyParam created_by int nullable Nouvel ID de l'utilisateur créateur. Exemple: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Rapport mis à jour avec succès",
     *   "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "status": "published" }
     * }
     * @response 404 { "success": false, "message": "Rapport non trouvé." }
     * @response 422 { "success": false, "message": "Validation échouée." }
     * @response 500 { "success": false, "message": "Erreur serveur." }
     */
    public function update(UpdateEventReportRequest $request, Event $event, EventReport $report)
    {
        $updatedReport = $this->service->updateReport($event, $report, $request->validated());
        Log::info($report);

        return successResponse('Rapport mis à jour avec succès', new EventReportResource($updatedReport));
    }

    /**
     * @group Administration - Événements
     * @subgroup Gestion des rapports
     *
     * Supprimer un rapport
     *
     * Supprime un rapport spécifique par son ID.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam report int required L'ID du rapport. Exemple: 1
     *
     * @response 204
     * @response 404 { "success": false, "message": "Rapport non trouvé." }
     * @response 401 { "success": false, "message": "Non autorisé." }
     */
    public function destroy(Event $event, EventReport $report)
    {
        $this->service->deleteReport($report->id);
        return successResponse('Rapport supprimé avec succès');
    }

    /**
     * @group Administration - Événements
     * @subgroup Gestion des rapports
     *
     * Valider un rapport
     *
     * Permet de valider un rapport d'événement par son ID.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam report int required L'ID du rapport. Exemple: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Rapport validé avec succès",
     *   "data": {
     *     "id": 1,
     *     "validated": true
     *   }
     * }
     * @response 404 { "success": false, "message": "Rapport non trouvé." }
     */
    public function validateReport(Event $event, EventReport $report)
    {
        $validatedReport = $this->service->validateReport($event, $report);
        return successResponse('Rapport validé avec succès', new EventReportResource($validatedReport));
    }

    /**
     * @group Administration - Événements
     * @subgroup Gestion des rapports
     *
     * Mettre à jour un rapport
     *
     * Met à jour un rapport en modifiant ses champs.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam report int required L'ID du rapport. Exemple: 1
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Rapport mis à jour avec succès",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "status": "published"
     *   }
     * }
     * @response 404 {
     *   "success": false,
     *   "message": "Rapport non trouvé."
     * }
     */
    public function updateReport(UpdateEventReportRequest $request, Event $event, EventReport $report)
    {
        $updatedReport = $this->service->updateReport($event, $report, $request->validated());
        return successResponse('Rapport mis à jour avec succès', new EventReportResource($updatedReport));
    }


    /**
     * @group Administration - Événements
     * @subgroup Gestion des rapports
     *
     * Générer un rapport PDF
     *
     * Génère un rapport PDF pour un événement spécifique.
     *
     * @authenticated
     * @urlParam event string required L'UUID de l'événement. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @urlParam report int required L'ID du rapport. Exemple: 1
     *
     * @response 200
     * @response 404 { "success": false, "message": "Rapport non trouvé." }
     */
    public function generateReportPdf(EventReport $report)
    {
        $pdf = $this->service->generateReportPdf($report);
        return response($pdf, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="rapport.pdf"');
    }



    public function downloadReportPdf(Request $request, string $eventUuid, string $reportUuid)
    {
        $event = Event::with(['reporter', 'moderator'])->where('uuid', $eventUuid)->firstOrFail();
        $report = EventReport::where('uuid', $reportUuid)->firstOrFail();

        $result = $this->service->generateDynamicReport($event, $report);

        return $result['pdf']->download($result['filename']);
    }
    // public function downloadReportPdf(Request $request, string $eventUuid, string $reportUuid)
    // {
    //     // Récupère l’événement et le rapport
    //     $event = Event::with(['reporter', 'moderator'])->where('uuid', $eventUuid)->firstOrFail();
    //     $report = EventReport::where('uuid', $reportUuid)->firstOrFail();

    //     // Données utiles (prends ce qui existe dans ta structure)
    //     $general = [
    //         'title'        => $event->title,
    //         'subject'      => $event->subject,
    //         'type'         => EventType::getLabel($event->type),
    //         'location'     => $event->location,
    //         'description'  => $event->description, // tu as dit vouloir la description de l’évènement
    //         'is_published' => (bool)($event->is_published ?? false),
    //         'reporter'     => $event->reporter?->last_name . ' ' . $event->reporter?->first_name,
    //         'moderator'    => $event->moderator?->last_name . ' ' . $event->moderator?->first_name,
    //     ];

    //     // Horaire effectif : on privilégie le schedule réel du rapport, sinon schedule de l’évènement
    //     $actualSchedule = $report->actual_schedule ?: $event->event_schedule;

    //     // Points discutés (titre + notes HTML)
    //     $discussionPoints = is_array($report->discussion_points)
    //         ? $report->discussion_points
    //         : json_decode($report->discussion_points ?? '[]', true);

    //     // Actions de suivi
    //     $actions = is_array($report->follow_up_actions)
    //         ? $report->follow_up_actions
    //         : json_decode($report->follow_up_actions ?? '[]', true);

    //     if (!empty($actions)) {
    //         foreach ($actions as &$action) {
    //             $assigneeUuid = $action['assignee_uuid'] ?? null;

    //             if ($assigneeUuid) {
    //                 $person = Employee::where('uuid', $assigneeUuid)->first()
    //                     ?? Contact::where('uuid', $assigneeUuid)->first();

    //                 if ($person) {
    //                     $action['action'] = $action['action'] ?? '—';
    //                     $action['assignee_name'] = $person->full_name ?? ($person->first_name . ' ' . $person->last_name ?? '—');
    //                     $action['assignee_email'] = $person->email ?? '—';
    //                     $action['due_date'] = $action['due_date'] ?? '—';
    //                 } else {
    //                     $action['action'] = '—';
    //                     $action['assignee_name'] = '—';
    //                     $action['assignee_email'] = '—';
    //                     $action['due_date'] = '—';
    //                 }
    //             }
    //         }
    //         unset($action);
    //     }

    //     // Présence prévue/constatée
    //     $attendance = is_array($report->attendance_sheet)
    //         ? $report->attendance_sheet
    //         : json_decode($report->attendance_sheet ?? '[]', true);

    //     if (!empty($attendance)) {
    //         $formattedAttendance = [];

    //         foreach ($attendance as $participant) {
    //             $uuid = $participant['uuid'] ?? null;
    //             $status = $participant['status'] ?? null;

    //             if (!$uuid) {
    //                 continue;
    //             }

    //             $p = Employee::where('uuid', $uuid)->first()
    //                 ?? Contact::where('uuid', $uuid)->first();

    //             if ($p) {
    //                 $formattedAttendance[] = [
    //                     'name'    => $p->full_name
    //                         ?? trim(($p->first_name ?? '') . ' ' . ($p->last_name ?? ''))
    //                         ?: '—',
    //                     'email'   => $p->email ?? '—',
    //                     'company' => $p->company->name
    //                         ?? ($p->company_name ?? '—'),
    //                     'type'    => $p instanceof \Modules\HRManagement\Entities\Employee
    //                         ? 'Interne'
    //                         : 'Externe',
    //                     'status'  => ucfirst($status ?? '—'),
    //                 ];
    //             }
    //         }

    //         $attendance = $formattedAttendance;
    //     }


    //     // Nouveaux participants le jour J
    //     $extraParticipants = is_array($report->external_participants)
    //         ? $report->external_participants
    //         : json_decode($report->external_participants ?? '[]', true);

    //     // Charger la vue
    //     $pdf = Pdf::loadView('administrativemanagement::event_reports.event_report', [
    //         'general'           => $general,
    //         'event'             => $event,
    //         'report'            => $report,
    //         'actualSchedule'    => $actualSchedule,
    //         'discussionPoints'  => $discussionPoints,
    //         'actions'           => $actions,
    //         'attendance'        => $attendance,
    //         'extraParticipants' => $extraParticipants,
    //     ])->setPaper('a4');

    //     $filename = 'Rapport-' . str($event->title)->slug() . '-' . ($report->code ?? $report->uuid) . '.pdf';

    //     return $pdf->download($filename);
    // }
}
