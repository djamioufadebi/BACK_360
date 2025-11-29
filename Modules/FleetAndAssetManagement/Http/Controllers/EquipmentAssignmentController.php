<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\EquipmentAssignment;
use Modules\FleetAndAssetManagement\Services\EquipmentAssignmentService;
use Modules\FleetAndAssetManagement\Http\Requests\StoreEquipmentAssignmentRequest;
use Modules\FleetAndAssetManagement\Http\Requests\ReturnEquipmentAssignmentRequest;
use Modules\FleetAndAssetManagement\Transformers\EquipmentAssignmentResource;

/**
 * @group Gestion des Assignations d'Equipements
 *
 * Ces points de terminaisons permettent de gérer les assignations d'équipements.
 */
class EquipmentAssignmentController extends Controller
{
    public function __construct(protected EquipmentAssignmentService $service) {}

    /**
     * Liste des affectations
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $data = $this->service->getAll($request);
        return successResponse('Listes des affectations', $data);
    }

    /**
     * Créer une affectation
     *
     * @authenticated
     * @bodyParam equipment_uuid string required UUID de l'équipement.
     * @bodyParam assignable_type string required site|employee|warehouse
     * @bodyParam assignable_id int required ID de la cible selon type
     * @bodyParam horameter_start number nullable
     * @bodyParam odometer_start number nullable
     * @bodyParam notes string nullable
     */
    public function store(StoreEquipmentAssignmentRequest $request)
    {
        $assignment = $this->service->createAssignment($request->validated());
        return successResponse('Affectation effectuée', $assignment);
    }

    /**
     * Détail d'une affectation
     *
     * @authenticated
     */
    public function show(EquipmentAssignment $equipmentAssignment)
    {
        $equipment_assignment = $equipmentAssignment->load(['equipment','assignable','returnedBy','creator','editor']);
        return successResponse('Affectation detail', new EquipmentAssignmentResource($equipment_assignment));
    }

    /**
     * Mettre à jour une affectation
     *
     * @authenticated
     */
    public function update(StoreEquipmentAssignmentRequest $request, EquipmentAssignment $equipmentAssignment)
    {
        $assignment = $this->service->updateAssignment($equipmentAssignment, $request->validated());
        return successResponse('Affectation mise à jour', new EquipmentAssignmentResource($assignment));
    }

    /**
     * Retourner l'équipement (marquer returned_at)
     *
     * @authenticated
     * @bodyParam returned_at datetime nullable Date de retour (default now)
     */
    public function return(EquipmentAssignment $equipmentAssignment, ReturnEquipmentAssignmentRequest $request)
    {
        $data = ['returned_at' => $request->input('returned_at', now()), 'returned_by' => auth()->id()];
        $assignment = $this->service->updateAssignment($equipmentAssignment, $data);

                // Optionnel: remettre équipement en available
        $eq = $assignment->equipment;
        if ($eq) {
            $eq->status = 'available';
            $eq->current_holder_id = null;
            $eq->save();
        }
        return successResponse('Equipement retourné', new EquipmentAssignmentResource($assignment));
    }

    /**
     * Supprimer une affectation
     *
     * @authenticated
     */
    public function destroy(EquipmentAssignment $equipmentAssignment)
    {
        $this->service->deleteAssignment($equipmentAssignment);
        return successResponse('Affectation supprimée');
    }
}
