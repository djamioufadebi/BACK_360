<?php

namespace Modules\TaskManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\TaskManagement\Entities\TaskPlanning;
use Modules\TaskManagement\Services\ReportService;
use Modules\TaskManagement\Http\Requests\GenerateReportRequest;

class ReportController extends Controller
{
    public function __construct(
        private ReportService $reportService
    ) {}

    /**
     * @group Rapports
     *
     * Générer un rapport des plannings et tâches.
     *
     * Permet de générer un rapport PDF des plannings, sections et tâches
     * en fonction de divers critères de filtrage.
     *
     * @authenticated
     *
     * @bodyParam start_date date Format YYYY-MM-DD. Date de début pour filtrer les plannings/tâches. Example: 2023-01-01
     * @bodyParam end_date date Format YYYY-MM-DD. Date de fin pour filtrer les plannings/tâches. Example: 2023-12-31
     * @bodyParam status string[] Statuts des tâches à inclure (pending, in_progress, completed, archived). Example: ["pending", "in_progress"]
     * @bodyParam assignee_ids int[] IDs des utilisateurs assignés à filtrer. Example: [1, 2]
     * @bodyParam creator_id int ID de l'utilisateur créateur à filtrer. Example: 1
     * @bodyParam planning_id int ID d'un planning spécifique à rapporter. Example: 5
     * @bodyParam section_id int ID d'une section spécifique à rapporter. Example: 10
     * @bodyParam tag_ids int[] IDs des tags de tâche à inclure. Example: [1, 3]
     * @bodyParam priority string[] Priorités des tâches à inclure (low, medium, high, urgent). Example: ["high", "urgent"]
     * @bodyParam report_type string Type de rapport (summary ou detailed). Défaut: detailed. Example: detailed
     * @bodyParam include_subtasks boolean Inclure les sous-tâches dans le rapport. Défaut: true. Example: true
     * @bodyParam include_comments boolean Inclure les commentaires des tâches dans le rapport. Défaut: false. Example: false
     * @bodyParam include_blocking_dependencies boolean Inclure les dépendances (tâches bloquantes/bloquées). Défaut: false. Example: false
     * @bodyParam sort_by string Champ pour le tri (e.g., due_date, priority, created_at). Défaut: created_at. Example: due_date
     * @bodyParam sort_direction string Direction du tri (asc ou desc). Défaut: asc. Example: desc
     *
     * @response 200 { "message": "Rapport généré avec succès", "file_name": "report-YYYY-MM-DD.pdf" } (téléchargement direct du PDF)
     * @response 422 scenario="validation_error" {
     * "message": "The given data was invalid.",
     * "errors": { "start_date": ["The start date does not match the format YYYY-MM-DD."] }
     * }
     * @response 401 scenario="Unauthenticated" { "message": "Unauthenticated." }
     */
    public function generatePlanningReport(GenerateReportRequest $request)
    {
        
        $pdf = $this->reportService->generatePlanningsReport($request->validated());

        $filename = 'plannings-report-' . now()->format('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }


    public function planningReport(TaskPlanning $planning)
    {
        $pdf = $this->reportService->planningReport($planning);

        $filename = 'planning-report-' . $planning->id . '-' . now()->format('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }
   
}
