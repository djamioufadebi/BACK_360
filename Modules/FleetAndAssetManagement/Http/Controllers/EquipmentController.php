<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Modules\FleetAndAssetManagement\Services\EquipmentService;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentListResource;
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
      return successResponse('Liste des équipements', EquipmentListResource::collection($equipments));
   }

   /**
    * Obtenir un équipement par son ID
    *
    * Ce point de terminaison permet d'accéder à un équipement par son ID.
    *
    * @authenticated
    * @bodyParam uuid string required Le UUID de l'équipement.
    */
   public function show(Equipment $equipment)
   {
    $equipment = $this->equipment_service->findById($equipment->id);
    $equipment->loadMissing(
      [
        'equipmentType',
        'assignments',
        'movements',
        'documents',
        'logbookEntries',
        'anomalies',
        'currentHolder',
        'maintenanceJobs',
        'maintenancePlans',
        'creator',
        'editor',
        'driver'
      ]
    );
      return successResponse('Détail de l\'equipement', new EquipmentResource($equipment));
   }

   /**
    * Créer un équipement
    *
    * Ce point de terminaison permet de créer un équipement.
    *
    * @authenticated
    * @bodyParam equipment_type_uuid string required Le UUID du type d'équipement.
    * @bodyParam location_uuid string nullable Le UUID de la localisation.
    * @bodyParam current_holder_uuid string nullable Le UUID du détenteur actuel.
    * @bodyParam driver_uuid string nullable Le UUID du conducteur.
    * @bodyParam department_uuid string nullable Le UUID du service/direction.
    * @bodyParam name string required Le nom de l'équipement.
    * @bodyParam brand string nullable La marque de l'équipement.
    * @bodyParam model string nullable Le modèle de l'équipement.
    * @bodyParam serial_number string nullable Le numéro de série de l'équipement.
    * @bodyParam registration_number string nullable Le numéro de registre de l'équipement.
    * @bodyParam status string nullable Le statut de l'équipement.
    * @bodyParam purchase_date string nullable La date d'achat de l'équipement.
    * @bodyParam warranty_until string nullable Date de fin de garantie de l'équipement.
    * @bodyParam hours_counter int nullable Nombre d'heures de l'équipement.
    * @bodyParam odometer int nullable Nombre de kilomètres de l'équipement.
    * @bodyParam metadata array nullable Metadata de l'équipement.
    * @bodyParam is_active bool nullable Statut de l'équipement.
    */
   public function store(StoreEquipmentRequest $request)
   {
      $equipment = $this->equipment_service->createEquipment($request->validated());
      $equipment->loadMissing(
        [
          'equipmentType',
          'assignments',
          'movements',
          'documents',
          'logbookEntries',
          'anomalies',
          'currentHolder',
          'maintenanceJobs',
          'maintenancePlans',
          'creator',
          'editor',
          'driver'
        ]
      );
      return successResponse('Equipement enregistré avec succès', new EquipmentListResource($equipment));
   }

   /**
    * Mettre à jour un équipement
    *
    * Ce point de terminaison permet de mettre à jour un équipement.
    *
    * @authenticated
    * @bodyParam equipment_type_uuid string required Le UUID du type d'équipement.
    * @bodyParam location_uuid string nullable Le UUID de la localisation.
    * @bodyParam current_holder_uuid string nullable Le UUID du détenteur actuel.
    * @bodyParam driver_uuid string nullable Le UUID du conducteur.
    * @bodyParam department_uuid string nullable Le UUID du service/direction.
    * @bodyParam name string required Le nom de l'équipement.
    * @bodyParam brand string nullable La marque de l'équipement.
    * @bodyParam model string nullable Le modèle de l'équipement.
    * @bodyParam serial_number string nullable Le numéro de série de l'équipement.
    * @bodyParam registration_number string nullable Le numéro de registre de l'équipement.
    * @bodyParam status string nullable Le statut de l'équipement.
    * @bodyParam purchase_date string nullable La date d'achat de l'équipement.
    * @bodyParam warranty_until string nullable Date de fin de garantie de l'équipement.
    * @bodyParam hours_counter int nullable Nombre d'heures de l'équipement.
    * @bodyParam odometer int nullable Nombre de kilomètres de l'équipement.
    * @bodyParam metadata array nullable Metadata de l'équipement.
    * @bodyParam is_active bool nullable Statut de l'équipement.
    */
   public function update(UpdateEquipmentRequest $request, Equipment $equipment)
   {
      $equipment= $this->equipment_service->updateEquipment($equipment, $request->validated());
      $equipment->loadMissing(
        [
          'equipmentType',
          'assignments',
          'movements',
          'documents',
          'logbookEntries',
          'anomalies',
          'currentHolder',
          'maintenanceJobs',
          'maintenancePlans',
          'driver'
        ]
      );
      return successResponse('Equipement mis à jour avec succès', new EquipmentResource($equipment));
   }

   /**
    * Supprimer un équipement
    *
    * Ce point de terminaison permet de supprimer un équipement.
    *
    * @authenticated
    * @bodyParam uuid string required Le UUID de l'équipement.
    */
   public function destroy(Equipment $equipment)
   {
      $equipment= $this->equipment_service->deleteEquipment($equipment);
      return successResponse('Equipement supprimé avec succès');
   }


   /**
    * Obtenir la liste des équipements
    *
    * Ce point de terminaison permet d'accéder à la liste des équipements.
    *
    * @authenticated
    */
   public function inventory(Request $request)
   {
       $data = $this->equipment_service->getInventorySummary($request);

      return successResponse('Liste des équipements', $data);
   }
    
}
