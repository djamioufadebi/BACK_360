<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\EquipmentType;
use Modules\FleetAndAssetManagement\Services\EquipmentTypeService;
use Modules\FleetAndAssetManagement\Transformers\EquipmentTypeResource;
use Modules\FleetAndAssetManagement\Http\Requests\StoreEquipmentTypeRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdateEquipmentTypeRequest;

class EquipmentTypeController extends Controller
{
   public function __construct(protected EquipmentTypeService $equipment_service) {}

   /**
    * Obtenir tous les types d'équipements
    *
    * Ce point de terminaison permet d'accéder à la liste des types d'équipements.
    *
    * @authenticated
    */
   public function index(Request $request)
   {
      $equipments = $this->equipment_service->getAll($request);
      return successResponse('Liste des types d\'equipements', EquipmentTypeResource::collection($equipments));
   }

   /**
    * Obtenir un type d'équipement par son ID
    *
    * Ce point de terminaison permet d'accéder à un type d'équipement par son ID.
    *
    * @authenticated
    */
   public function show(EquipmentType $equipment_type)
   {

    $equipment = $this->equipment_service->findById($equipment_type->id);
    $equipment->loadMissing(['equipments','creator','editor']);
      return successResponse('Détail du type d\'equipement', new EquipmentTypeResource($equipment));
   }

   /**
    * Créer un type d\'equipement
    *
    * Ce point de terminaison permet de créer un type d'équipement.
    *
    * @authenticated
    * @bodyParam name string required Le nom du type d'équipement.
    * @bodyParam description string nullable La description du type d'équipement.
    * @bodyParam characteristic json|array nullable Les caractéristiques du type d'équipement.
    * @bodyParam properties_category_uuid string nullable L'UUID de la catégorie de l'équipement.
    * @bodyParam is_active boolean nullable L'état actif du type d'équipement.
    */
   public function store(StoreEquipmentTypeRequest $request)
   {
      $equipment = $this->equipment_service->createEquipmentType($request->validated());
      $equipment->loadMissing(['equipments','creator','editor']);
      return successResponse('Type d\'equipement enregistré avec succès', new EquipmentTypeResource($equipment));
   }

   /**
    * Mettre à jour un type d\'equipement
    *
    * Ce point de terminaison permet de mettre à jour un type d\'equipement.
    *
    * @authenticated
    * @bodyParam name string required Le nom du type d'équipement.
    * @bodyParam description string nullable La description du type d'équipement.
    * @bodyParam characteristic json|array nullable Les caractéristiques du type d'équipement.
    * @bodyParam properties_category_uuid string nullable L'UUID de la catégorie de l'équipement.
    * @bodyParam is_active boolean nullable L'état actif du type d'équipement.
    */
   public function update(UpdateEquipmentTypeRequest $request, EquipmentType $equipment_type)
   {
      $equipment= $this->equipment_service->updateEquipmentType($equipment_type, $request->validated());
      $equipment->loadMissing(['equipments','creator','editor']);
      return successResponse('Type d\'equipement mis à jour avec succès', new EquipmentTypeResource($equipment));
   }

   /**
    * Supprimer un type d\'equipement
    *
    * Ce point de terminaison permet de supprimer un type d\'equipement.
    *
    * @authenticated
    */
   public function destroy(EquipmentType $equipment_type)
   {
      $equipment= $this->equipment_service->deleteEquipmentType($equipment_type);
      return successResponse('Type d\'equipement supprimé avec succès');
   }

   /**
    * Activer ou desactiver un type d\'equipement
    *
    * Ce point de terminaison permet d'activer ou desactiver un type d\'equipement.
    *
    * @authenticated
    */
   public function activate(EquipmentType $equipment_type)
   {
      $equipment= $this->equipment_service->activateEquipmentType($equipment_type);
      $custom_message = $equipment->is_active ? 'Type d\'equipement activé avec succès' : 'Type d\'equipement desactivé avec succès';
      return successResponse($custom_message, new EquipmentTypeResource($equipment));
   }
}
