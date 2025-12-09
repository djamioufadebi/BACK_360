<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJob;
use Modules\FleetAndAssetManagement\Services\MaintenanceJobService;
use Modules\FleetAndAssetManagement\Transformers\MaintenanceJobResource;
use Modules\FleetAndAssetManagement\Transformers\MaintenanceJobListResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreMaintenanceJobRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateMaintenanceJobRequest;

/**
 * @group Planification et exécution des maintenances
 *
 * Endpoints pour gérer les ordres de maintenance des équipements (création, mise à jour, suppression, consultation).
 *
 * Les routes utilisent le route model binding sur le champ `uuid`.
 */
class MaintenanceJobController extends Controller
{
    public function __construct(protected MaintenanceJobService $maintenance_job_service) {}

    /**
     * Liste des ordres de maintenance
     *
     * Retourne la liste paginée des ordres de maintenance avec les relations essentielles.
     *
     * @authenticated
     * @queryParam per_page int Nombre d'éléments par page. Example: 20
     * @queryParam q string Recherche texte sur le titre / description. Example: vidange
     *
     * @response {
     *  "message": "Liste des maintenances",
     *  "data": [ { "id": 1, "uuid": "...", "title": "Vidange", "status": "planned", "equipment_id": 12, "created_at": "2025-12-01 08:00:00" } ]
     * }
     */
    public function index(Request $request)
    {
        $maintenance_jobs = $this->maintenance_job_service->getAll($request);
        return successResponse("Liste des maintenances", MaintenanceJobListResource::collection($maintenance_jobs));
    }

    /**
     * Créer un ordre de maintenance
     *
     * Crée un ordre (preventive ou corrective) pour un équipement.
     *
     * @authenticated
     * @bodyParam equipment_uuid string required UUID de l'équipement. Example: a66bfe41-5b27-4bfb-b9a9-3059268ffca9
     * @bodyParam maintenance_plan_uuid integer nullable uuid du plan de maintenance lié. Example: a66bfe41-5b27-4bfb-b9a9-3059268ffca9
     * @bodyParam title string required Titre de l'intervention. Example: Vidange + filtre
     * @bodyParam type string required preventive|corrective Type d'intervention. Example: preventive
     * @bodyParam started_at datetime nullable Date/heure de début. Example: 2025-12-01T08:00:00Z
     * @bodyParam ended_at datetime nullable Date/heure de fin. Example: 2025-12-01T12:30:00Z
     * @bodyParam workshop string nullable internal|external Atelier (interne/externe). Example: internal
     * @bodyParam technician_uuid string nullable UUID du technicien/contact. Example: 2bc3e366-b7da-45d8-a665-757b8a89da71
     * @bodyParam cost numeric nullable Coût total connu. Example: 200
     * @bodyParam downtime_hours numeric nullable Heures d'arrêt machine. Example: 4
     * @bodyParam description string nullable Description détaillée.
     *
     * @response 201 {
     *  "message": "Maintenance enregistrée",
     *  "data": { "id": 42, "uuid": "....", "title": "Vidange + filtre", "status": "planned" }
     * }
     */
    public function store(StoreMaintenanceJobRequest $request)
    {
        $maintenance_job = $this->maintenance_job_service->createMaintenanceJob($request->validated());
        return successResponse("Maintenance enregistrée", new MaintenanceJobListResource($maintenance_job));
    }

    /**
     * Détail d'un ordre de maintenance
     *
     * Retourne les détails d'un ordre de maintenance, avec relations chargées:
     * equipment, technician, maintenancePlan, creator, editor.
     *
     * @authenticated
     * @urlParam maintenance_job uuid required UUID de l'ordre de maintenance. Example: a66bfe41-5b27-4bfb-b9a9-3059268ffca9
     *
     * @response {
     *  "message": "Détails maintenance",
     *  "data": { "id": 42, "uuid": "....", "title": "Vidange + filtre", "status": "in_progress", "started_at": "2025-12-01T08:00:00Z", "ended_at": null }
     * }
     */
    public function show(MaintenanceJob $maintenance_job)
    {
        $maintenance_job = $this->maintenance_job_service->findByUuid($maintenance_job->uuid);
        $maintenance_job->load(['equipment','technician','maintenancePlan', 'creator', 'editor']);

        return successResponse("Détails maintenance", new MaintenanceJobResource($maintenance_job));
    }

    /**
     * Mettre à jour un ordre de maintenance
     *
     * Permet de mettre à jour le statut, la date de fin, le coût, la description, etc.
     * Si `ended_at` est fourni, le service calcule automatiquement `downtime_hours` si possible.
     *
     * @authenticated
     * @urlParam maintenance_job uuid required UUID de l'ordre. Example: a66bfe41-5b27-4bfb-b9a9-3059268ffca9
     * @bodyParam ended_at datetime nullable Date/heure de fin. Example: 2025-12-01T12:30:00Z
     * @bodyParam status string nullable planned|in_progress|completed|cancelled Exemple: completed
     * @bodyParam cost numeric nullable Coût final. Example: 230
     * @bodyParam description string nullable Notes.
     *
     * @response {
     *  "message": "Maintenance mise à jour",
     *  "data": { "id": 42, "status": "completed", "ended_at": "2025-12-01T12:30:00Z" }
     * }
     */
    public function update(UpdateMaintenanceJobRequest $request, MaintenanceJob $maintenance_job)
    {
        $maintenance_job = $this->maintenance_job_service->updateMaintenanceJob($maintenance_job, $request->validated());
        return successResponse("Maintenance mise à jour", new MaintenanceJobListResource($maintenance_job));
    }

    /**
     * Supprimer un ordre de maintenance
     *
     * @authenticated
     * @urlParam maintenance_job uuid required UUID de l'ordre à supprimer.
     *
     * @response 200 {
     *  "message": "Maintenance supprimée"
     * }
     */
    public function destroy(MaintenanceJob $maintenance_job)
    {
        $this->maintenance_job_service->deleteMaintenanceJob($maintenance_job);
        return successResponse("Maintenance supprimée");
    }
}
