<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\MaintenancePlan;
use Modules\FleetAndAssetManagement\Services\MaintenancePlanService;
use Modules\FleetAndAssetManagement\Transformers\MaintenancePlanResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreMaintenancePlanRequest;
use Modules\FleetAndAssetManagement\Http\Requests\MaintenanceBeforeSaveRequest;

/**
 * @group Plannifications des maintenances
 * Gestion des plannifications de maintenance des équipements.
 */
class MaintenancePlanController extends Controller
{
    public function __construct(protected MaintenancePlanService $maintenance_plan_service) {}

    /**
     * Liste des plans de maintenance
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $maintenance_plans = $this->maintenance_plan_service->getAll($request);
        return successResponse('Liste des plans de maintenance', MaintenancePlanResource::collection($maintenance_plans));
    }

    /**
     * Créer un plan de maintenance
     *
     * @authenticated
     * @bodyParam name string required Le nom du plan de maintenance.
     * @bodyParam equipment_uuid string required UUID de l'équipement concerné.
     * @bodyParam type string required Type de la planification (kilométrique, horaire, calendrier).
     * @bodyParam every_value integer nullable La valeur de fréquence (par exemple, tous les 1000 km).
     * @bodyParam every_unit string nullable L'unité de fréquence (km, heures, mois).
     * @bodyParam next_due_km integer nullable Kilométrage prévu pour le prochain entretien.
     * @bodyParam next_due_hours integer nullable Nombre d'heures prévu pour le prochain entretien.
     * @bodyParam next_due_date string nullable La date du prochain entretien.
     * @bodyParam is_active boolean nullable Statut du plan de maintenance.
     */
    public function store(StoreMaintenancePlanRequest $request)
    {
        $maintenance_plan = $this->maintenance_plan_service->createMaintenancePlan($request->validated());
        return successResponse('Plan de maintenance créé avec succès', new MaintenancePlanResource($maintenance_plan));
    }

    /**
     * Détail d'un plan de maintenance
     *
     * @authenticated
     * @urlParam uuid string required UUID du plan de maintenance.
     */
    public function show(MaintenancePlan $maintenance_plan)
    {
        $maintenance_plan = $this->maintenance_plan_service->findById($maintenance_plan->id);
        $maintenance_plan->load(['equipment', 'creator', 'editor']);
        return successResponse('Détail du plan de maintenance', new MaintenancePlanResource($maintenance_plan));
    }

    /**
     * Mettre à jour un plan de maintenance
     *
     * @authenticated
     * @bodyParam name string required Le nom du plan de maintenance.
     * @bodyParam equipment_uuid string required UUID de l'équipement concerné.
     * @bodyParam type string required Type de la planification (kilométrique, horaire, calendrier).
     * @bodyParam every_value integer nullable La valeur de fréquence (par exemple, tous les 1000 km).
     * @bodyParam every_unit string nullable L'unité de fréquence (km, heures, mois).
     * @bodyParam next_due_km integer nullable Kilométrage prévu pour le prochain entretien.
     * @bodyParam next_due_hours integer nullable Nombre d'heures prévu pour le prochain entretien.
     * @bodyParam next_due_date string nullable La date du prochain entretien.
     * @bodyParam is_active boolean nullable Statut du plan de maintenance.
     */
    public function update(StoreMaintenancePlanRequest $request, MaintenancePlan $maintenance_plan)
    {
        $updated_plan = $this->maintenance_plan_service->updateMaintenancePlan($maintenance_plan, $request->validated());
        return successResponse('Plan de maintenance mis à jour', new MaintenancePlanResource($updated_plan));
    }

    /**
     * Supprimer un plan de maintenance
     *
     * @authenticated
     * @urlParam uuid string required UUID du plan de maintenance.
     */
    public function destroy(MaintenancePlan $maintenance_plan)
    {
        $this->maintenance_plan_service->deleteMaintenancePlan($maintenance_plan);
        return successResponse('Plan de maintenance supprimé avec succès');
    }


    /**
     * Activer/Désactiver 
     * 
     */
    public function activate(MaintenancePlan $maintenance_plan)
    {
        $maintenancePlan = $this->maintenance_plan_service->activateMaintenancePlan($maintenance_plan);
        $customMessage = $maintenancePlan->is_active ? 'Plan de maintenance activé avec succès' : 'Plan de maintenance désactivé avec succès';
        return successResponse($customMessage, new MaintenancePlanResource($maintenancePlan));
    }

    /**
     * Calculer la prochaine date de maintenance avant enregistrement
     *
     * Ce point de terminaison permet de calculer la prochaine date de maintenance
     * en fonction des valeurs saisies (type de maintenance, valeurs, etc.) et de l'équipement.
     *
     * @authenticated
     * @bodyParam equipment_uuid string required Le UUID de l'équipement.
     * @bodyParam type string required Le type de maintenance ('kilometric', 'hourly', 'calendar').
     * @bodyParam every_value integer required La valeur associée à la périodicité.
     * @bodyParam every_unit string nullable L'unité de la périodicité ('km', 'hours', 'months').
     * @bodyParam last_done_km integer nullable Le dernier kilométrage effectué.
     * @bodyParam last_done_hours integer nullable Le dernier nombre d'heures d'utilisation effectué.
     * @bodyParam last_done_date string nullable La dernière date de maintenance (au format 'Y-m-d').
     */
    public function calculateNextMaintenanceBeforeSave(MaintenanceBeforeSaveRequest $request)
    {
        $validated = $request->validated();

        $next_due = $this->maintenance_plan_service->calculateNextMaintenanceBeforeSave($validated);

        return successResponse('Prochaine date de maintenance calculée', $next_due);
    }
}
