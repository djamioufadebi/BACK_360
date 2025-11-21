<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Services\EquipmentService;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreEquipmentRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateEquipmentRequest;

/**
 * @group Gestion des Equipements
 *
 * Ces points de terminaisons permettent de gérer les équipements.
 */
class EquipmentController extends Controller
{
   public function __construct(protected EquipmentService $equipment_service) {}

   /**
    * Obtenir tous les équipements
    *
    * Ce point de terminaison permet d'accéder à la liste des équipements.
    *
    * @authenticated
    */
   public function index(Request $request)
   {
      $equipments = $this->equipment_service->getAll($request);
      return successResponse('Liste des équipements', EquipmentResource::collection($equipments));
   }

   /**
    * Obtenir un équipement par son ID
    *
    * Ce point de terminaison permet d'accéder à un équipement par son ID.
    *
    * @authenticated
    */
   public function show(Equipment $equipment)
   {
    $equipment = $this->equipment_service->findById($equipment->id);
    $equipment->loadMissing(['type','assignments','documents']);
      return successResponse('Détail de l\'equipement', new EquipmentResource($equipment));
   }

   /**
    * Créer un équipement
    *
    * Ce point de terminaison permet de créer un équipement.
    *
    * @authenticated
    */
   public function store(StoreEquipmentRequest $request)
   {
      $equipment = $this->equipment_service->createEquipment($request->validated());
      $equipment->loadMissing(['type','assignments','documents']);
      return successResponse('Equipement enregistré avec succès', new EquipmentResource($equipment));
   }

   /**
    * Mettre à jour un équipement
    *
    * Ce point de terminaison permet de mettre à jour un équipement.
    *
    * @authenticated
    */
   public function update(UpdateEquipmentRequest $request, Equipment $equipment)
   {
      $equipment= $this->equipment_service->updateEquipment($equipment, $request->validated());
      $equipment->loadMissing(['type','assignments','documents']);
      return successResponse('Equipement mis à jour avec succès', new EquipmentResource($equipment));
   }

   /**
    * Supprimer un équipement
    *
    * Ce point de terminaison permet de supprimer un équipement.
    *
    * @authenticated
    */
   public function destroy(Equipment $equipment)
   {
      $equipment= $this->equipment_service->deleteEquipment($equipment);
      return successResponse('Equipement supprimé avec succès');
   }
    
}
