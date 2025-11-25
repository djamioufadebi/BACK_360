<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\EquipmentMovement;
use Modules\FleetAndAssetManagement\Services\EquipmentMovementService;
use Modules\FleetAndAssetManagement\Http\Requests\StoreMovementRequest;
use Modules\FleetAndAssetManagement\Transformers\EquipmentMovementResource;
   /**
 * @group Equipment Movements
 * Gestion des déplacements ponctuels des équipements.
 */
class EquipmentMovementController extends Controller
{
    public function __construct(protected EquipmentMovementService $service) {}

    /**
     * Liste des mouvements
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $data = $this->service->getAll($request);
        return successResponse('Liste des mouvements', $data);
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
    public function store(StoreMovementRequest $request)
    {
        $movement = $this->service->createMovement($request->validated());
        return successResponse('Mouvement créé', new EquipmentMovementResource($movement));
    }

    /**
     * Détail d'un mouvement
     *
     * @authenticated
     * @urlParam uuid string required UUID du mouvement.
     */
    public function show(EquipmentMovement $equipmentMovement)
    {
        $equipmentMovement = $this->service->findById($equipmentMovement->id);
        $equipmentMovement->load(['equipment','fromSite','toSite','driver','creator','editor']);
        return successResponse('Détail du mouvement', new EquipmentMovementResource($equipmentMovement));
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
    public function update(StoreMovementRequest $request, EquipmentMovement $equipmentMovement)
    {
        $movement = $this->service->updateMovement($equipmentMovement, $request->validated());
        return successResponse('Mouvement mis à jour', new EquipmentMovementResource($movement));
    }

    /**
     * Supprimer un mouvement
     *
     * @authenticated
     * @urlParam uuid string required UUID du mouvement.
     */
    public function destroy(EquipmentMovement $equipmentMovement)
    {
        $this->service->deleteMovement($equipmentMovement);
        return successResponse('Mouvement supprimé');
    }
}
