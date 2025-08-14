<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Support\Renderable;
use Symfony\Component\HttpFoundation\Response;
use Modules\AdministrativeManagement\Services\EventReportService;
use Modules\AdministrativeManagement\Http\Requests\UpdateEventReportRequest;
use Modules\AdministrativeManagement\Transformers\EventReport\EventReportResource;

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
    public function index(Request $request, string $event)
    {
        $reports = $this->service->getAllReports($event);
        return successResponse('Liste des rapports', $reports);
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
     * @response 404 {
     *   "success": false,
     *   "message": "Rapport non trouvé."
     * }
     */
    public function show(string $event, int $report)
    {
        $report = $this->service->findReportById($report);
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
     * @bodyParam participants_list json nullable Nouvelle liste des participants. Exemple: [1, 3]
     * @bodyParam satisfaction_rating int nullable Nouvelle note de satisfaction (1-5). Exemple: 5
     * @bodyParam feedback_summary string nullable Nouveau résumé des retours. Exemple: Retours très positifs
     * @bodyParam follow_up_actions json nullable Nouvelles actions à suivre. Exemple: ["Action 2"]
     * @bodyParam tags json nullable Nouveaux tags. Exemple: ["projet", "urgence"]
     * @bodyParam document_path string nullable Nouveau chemin du document. Exemple: /uploads/report_v2.pdf
     * @bodyParam attendance_sheet string nullable Nouvelle feuille de présence. Exemple: /uploads/attendance_v2.pdf
     * @bodyParam created_by int nullable Nouvel ID de l'utilisateur créateur. Exemple: 1
     *
     * @response 200 { ... }
     * @response 422 { ... }
     * @response 500 { ... }
     */
    public function update(UpdateEventReportRequest $request, string $event, int $report)
    {
        try {
            $updatedReport = $this->service->updateReport($report, $request->validated());
            return successResponse('Rapport mis à jour avec succès', new EventReportResource($updatedReport));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la mise à jour du rapport: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Une erreur est survenue.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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
    public function destroy(string $event, int $report)
    {
        try {
            $this->service->deleteReport($report);
            return successResponse('Rapport supprimé avec succès');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression du rapport: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Rapport non trouvé.'], Response::HTTP_NOT_FOUND);
        }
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
    public function validateReport(string $event, int $report)
    {
        try {
            $validatedReport = $this->service->validateReport($event, $report);
            return successResponse('Rapport validé avec succès', new EventReportResource($validatedReport));
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la validation du rapport: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Rapport non trouvé.'], Response::HTTP_NOT_FOUND);
        }
    }

}
