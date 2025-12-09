<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJob;
use Modules\FleetAndAssetManagement\Entities\MaintenanceJobSparePart;
use Modules\FleetAndAssetManagement\Services\MaintenanceJobSparePartService;
use Modules\FleetAndAssetManagement\Transformers\MaintenanceJobSparePartResource;
use Modules\FleetAndAssetManagement\Transformers\MaintenanceJobSparePartListResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreMaintenanceJobSparePartRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateMaintenanceJobSparePartRequest;

/**
 * @group Maintenance - Pièces détachées pour interventions
 *
 * Gère les pièces utilisées pour un ordre de maintenance (CRUD).
 * Route model binding attendu sur le champ `uuid`.
 */
class MaintenanceJobSparePartController extends Controller
{
    public function __construct(protected MaintenanceJobSparePartService $jobSparePartService) {}

    /**
     * Liste des pièces d'une maintenance
     *
     * @authenticated
     * @queryParam maintenance_job_uuid string nullable Filtrer par maintenance job UUID. Example: f1a2b3c4-....
     *
     * @response {
     *  "message": "Liste",
     *  "data": [ { "id": 101, "maintenance_job_id": 42, "spare_part_id": 7, "quantity": 1 } ]
     * }
     */
    public function index(MaintenanceJob $maintenance_job, Request $request)
    {
        $list = $this->jobSparePartService->getAll($maintenance_job, $request);
        return successResponse('Liste des pièces', MaintenanceJobSparePartListResource::collection($list));
    }

    /**
     * Ajouter une pièce à une maintenance
     *
     * @authenticated
     * @bodyParam maintenance_job_uuid string required UUID de la maintenance. Example: f1a2b3c4-....
     * @bodyParam spare_part_uuid string required UUID de la pièce. Example: 3d2c1b0a-....
     * @bodyParam quantity number required Quantité. Example: 1
     * @bodyParam unit_price number required Prix unitaire. Example: 15.5
     *
     * @response 201 {
     *  "message": "Pièce enregistrée pour l'intervention",
     *  "data": { "id": 101, "quantity": 1, "total_price": 15.5 }
     * }
     */
    public function store(MaintenanceJob $maintenance_job, StoreMaintenanceJobSparePartRequest $request)
    {
        $payload = $request->validated();
        $item = $this->jobSparePartService->createMaintenanceJobSparePart($maintenance_job, $payload);
        return successResponse('Pièce enregistrée pour l\'intervention', new MaintenanceJobSparePartResource($item));
    }

    /**
     * Détails d'une pièce utilisée
     *
     * @authenticated
     * @urlParam maintenance_job_spare_part uuid required UUID de la ressource. Example: 9f8e7d6c-....
     */
    public function show(MaintenanceJob $maintenance_job, MaintenanceJobSparePart $maintenance_job_spare_part)
    {
        $item = $this->jobSparePartService->findById($maintenance_job_spare_part->id, $maintenance_job);
        return successResponse('Détail pièce', new MaintenanceJobSparePartResource($item));
    }

    /**
     * Mettre à jour la quantité / prix / description d'une pièce
     *
     * @authenticated
     * @bodyParam quantity number nullable Quantité. Example: 2
     * @bodyParam unit_price number nullable Prix unitaire. Example: 15.5
     * @bodyParam description string nullable Description.
     *
     * @response {
     *  "message": "Pièce mise à jour",
     *  "data": { "id": 101, "quantity": 2, "total_price": 31.0 }
     * }
     */
    public function update(MaintenanceJob $maintenance_job, MaintenanceJobSparePart $maintenance_job_spare_part, UpdateMaintenanceJobSparePartRequest $request )
    {
        $item = $this->jobSparePartService->updateMaintenanceJobSparePart($maintenance_job, $maintenance_job_spare_part, $request->validated());
        return successResponse('Pièce mise à jour', new MaintenanceJobSparePartResource($item));
    }

    /**
     * Supprimer une pièce
     *
     * @authenticated
     * @urlParam maintenance_job_spare_part uuid required UUID de la ressource.
     */
    public function destroy(MaintenanceJob $maintenance_job, MaintenanceJobSparePart $maintenance_job_spare_part)
    {
        $this->jobSparePartService->deleteMaintenanceJobSparePart($maintenance_job, $maintenance_job_spare_part);
        return successResponse('Pièce supprimée');
    }
}
