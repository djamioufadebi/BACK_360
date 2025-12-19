<?php

namespace Modules\FleetAndAssetManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\FleetAndAssetManagement\Entities\PropertiesCategory;
use Modules\FleetAndAssetManagement\Services\PropertiesCategoryService;
use Modules\FleetAndAssetManagement\Transformers\PropertiesCategoryResource;
use Modules\FleetAndAssetManagement\Http\Requests\StorePropertiesCategoryRequest;
use Modules\FleetAndAssetManagement\Http\Requests\UpdatePropertiesCategoryRequest;

/**
 * @group Gestion des catégories de biens
 *
 * API pour gérer le catalogue des catégories de biens : création, lecture, mise à jour et suppression.
 * Toutes les routes attendent une authentification.
 */
class PropertiesCategoryController extends Controller
{

   public function __construct(protected PropertiesCategoryService $properties_category_service) {}

   public function index(Request $request)
   {
      $properties_categories = $this->properties_category_service->getAll($request);
      return successResponse('Liste des catégories de biens', PropertiesCategoryResource::collection($properties_categories));
   }

   /**
    * Obtenir le détail d'une catégorie de bien
    *
    * Ce point de terminaison permet d'accéder au détail d'une catégorie de bien par son uuid.
    *
    * @authenticated
    * @bodyParam uuid string required Le UUID de la catégorie de bien.
    */
   public function show(PropertiesCategory $properties_category)
   {
    $properties_category = $this->properties_category_service->findById($properties_category->id);
    $properties_category->loadMissing([
      'creator',
      'editor',
      'equipments'
    ]);
      return successResponse('Détail de la catégorie de bien', new PropertiesCategoryResource($properties_category));
   }

   /**
    * Créer une catégorie de bien
    *
    * Ce point de terminaison permet de créer une catégorie de bien.
    *
    * @authenticated
    * @bodyParam name string required Le nom de la catégorie de bien.
    * @bodyParam description string nullable La description de la catégorie de bien.
    * @bodyParam is_active bool nullable Statut de la catégorie de bien.
    * @bodyParam type string nullable Type de la catégorie de bien.
    * @bodyParam parent_uuid string nullable UUID du parent de la catégorie de bien.
    * @bodyParam status string nullable Statut de la catégorie de bien.
    */
   public function store(StorePropertiesCategoryRequest $request)
   {
      $properties_category = $this->properties_category_service->createPropertiesCategory($request->validated());
      $properties_category->loadMissing([
        'creator',
        'editor',
        'equipments',
        'manager'
      ]);
      return successResponse('Catégorie de bien enregistrée avec succès', new PropertiesCategoryResource($properties_category));
   }

   /**
    * Mettre à jour une catégorie de bien
    *
    * Ce point de terminaison permet de mettre à jour une catégorie de bien.
    *
    * @authenticated
    * @bodyParam name string required Le nom de la catégorie de bien.
    * @bodyParam description string nullable La description de la catégorie de bien.
    * @bodyParam is_active bool nullable Statut de la catégorie de bien.
    * @bodyParam type string nullable Type de la catégorie de bien.
    * @bodyParam parent_uuid string nullable UUID du parent de la catégorie de bien.
    * @bodyParam status string nullable Statut de la catégorie de bien.
    */
   public function update(UpdatePropertiesCategoryRequest $request, PropertiesCategory $properties_category)
   {
      $properties_category = $this->properties_category_service->updatePropertiesCategory($properties_category, $request->validated());
      $properties_category->loadMissing([
        'creator',
        'editor',
        'equipments',
        'manager'
      ]);
      return successResponse('Catégorie de bien mise à jour avec succès', new PropertiesCategoryResource($properties_category));
   }

   /**
    * Supprimer une catégorie de bien
    *
    * Ce point de terminaison permet de supprimer une catégorie de bien.
    *
    * @authenticated
    * @bodyParam uuid string required Le UUID de la catégorie de bien.
    */
   public function destroy(PropertiesCategory $properties_category)
   {
      $properties_category = $this->properties_category_service->deletePropertiesCategory($properties_category);
      return successResponse('Catégorie de bien supprimée avec succès');
   }

   public function getEquipments(PropertiesCategory $properties_category)
   {
      $properties_category = $this->properties_category_service->getEquipments($properties_category);
      return successResponse('Liste des équipements', new PropertiesCategoryResource($properties_category));
   }

   /**
    * Activer/Desactiver une catégorie de bien
    *
    * Ce point de terminaison permet d'activer/desactiver une catégorie de bien.
    *
    * @authenticated
    * @bodyParam uuid string required Le UUID de la catégorie de bien.
    */
   public function activate(PropertiesCategory $properties_category)
   {
    $properties_category = $this->properties_category_service->activate($properties_category);
    $custom_message = $properties_category->is_active ? 'activé' : 'desactivé';
    return successResponse('Catégorie de bien ' . $custom_message . ' avec succès', new PropertiesCategoryResource($properties_category));
   }
}
