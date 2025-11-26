<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\MaintenancePlan;
use Modules\FleetAndAssetManagement\Services\MaintenancePlanService;
use Modules\FleetAndAssetManagement\Http\Requests\StoreMaintenancePlanRequest;
use Modules\FleetAndAssetManagement\Transformers\MaintenancePlanResource;

/**
 * @group Plannifications des maintenances
 * Gestion des déplacements ponctuels des équipements.
 */
class MaintenancePlanController extends Controller
{
    public function __construct(protected MaintenancePlanService $maintenance_plan_service) {}

    /**
     * Liste des mouvements
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $maintenance_plans = $this->maintenance_plan_service->getAll($request);
        return successResponse('Liste des plans de maintenance', MaintenancePlanResource::collection($maintenance_plans));
    }

    /**
     * Créer un mouvement
     *
     * @authenticated
     * @bodyParam equipment_uuid string required UUID de l'équipement.
     * @bodyParam from_site_uuid string nullable UUID du site départ.
     * @bodyParam to_site_uuid string nullable UUID du site arrivée.
     * @bodyParam driver_uuid string nullable UUID du conducteur.
     * @bodyParam purpose string required transfer|maintenance|rental|repair|test|other
     * @bodyParam started_at string nullable Date de début.
     * @bodyParam ended_at string nullable Date de fin.
     * @bodyParam odometer_start string nullable Odomètre de début.
     * @bodyParam odometer_end string nullable Odomètre de fin.
     * @bodyParam horameter_start string nullable Horamètre de début.
     * @bodyParam horameter_end string nullable Horamètre de fin.
     * @bodyParam fuel_used string nullable Quantité de carburant utilisée.
     * @bodyParam notes string nullable Notes.
     */
    public function store(StoreMaintenancePlanRequest $request)
    {
        $maintenance_plan = $this->maintenance_plan_service->createMaintenancePlan($request->validated());
        return successResponse('Plan de maintenance créé', new MaintenancePlanResource($maintenance_plan));
    }

    /**
     * Détail d'un mouvement
     *
     * @authenticated
     * @urlParam uuid string required UUID du mouvement.
     */
    public function show(MaintenancePlan $maintenance_plan)
    {
        $maintenance_plan = $this->maintenance_plan_service->findById($maintenance_plan->id);
        $maintenance_plan->load(['equipment','fromSite','toSite','driver','creator','editor']);
        return successResponse('Détail du plan de maintenance', new MaintenancePlanResource($maintenance_plan));
    }

    /**
     * Mettre à jour un mouvement (ex: ended_at)
     *
     * @authenticated
    * @bodyParam purpose string required transfer|maintenance|rental|repair|test|other
     * @bodyParam started_at string nullable Date de début.
     * @bodyParam ended_at string nullable Date de fin.
     * @bodyParam odometer_start string nullable Odomètre de début.
     * @bodyParam odometer_end string nullable Odomètre de fin.
     * @bodyParam horameter_start string nullable Horamètre de début.
     * @bodyParam horameter_end string nullable Horamètre de fin.
     * @bodyParam fuel_used string nullable Quantité de carburant utilisée.
     * @bodyParam notes string nullable Notes.
     */
    public function update(StoreMaintenancePlanRequest $request, MaintenancePlan $maintenance_plan)
    {
        $movement = $this->maintenance_plan_service->updateMaintenancePlan($maintenance_plan, $request->validated());
        return successResponse('Plan de maintenance mis à jour', new MaintenancePlanResource($movement));
    }

    /**
     * Supprimer un mouvement
     *
     * @authenticated
     * @urlParam uuid string required UUID du mouvement.
     */
    public function destroy(MaintenancePlan $maintenance_plan)
    {
        $this->maintenance_plan_service->deleteMaintenancePlan($maintenance_plan);
        return successResponse('Plan de maintenance supprimé');
    }
}
