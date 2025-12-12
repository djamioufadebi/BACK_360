<?php

namespace Modules\ProductManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\ProductManagement\Entities\Inventory;
use Modules\ProductManagement\Services\InventoryService;
use Modules\ProductManagement\Transformers\InventoryResource;
use Modules\ProductManagement\Transformers\InventoryListResource;
use Modules\ProductManagement\Http\Requests\StoreInventoryRequest;
use Modules\ProductManagement\Http\Requests\UpdateInventoryRequest;

/**
 * @group Gestion des Inventaires
 *
 * Ces points de terminaisons permettent de gérer les inventaires.
 */
class InventoryController extends Controller
{
    public function __construct(protected InventoryService $inventory_service) {}

    /**
     * Obtenir toutes les inventaires
     *
     * Ce point de terminaison permet d'accéder à la liste des inventaires.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $categories = $this->inventory_service->getAllInventories($request);

        return successResponse('Liste des inventaires', InventoryListResource::collection($categories));
    }

    /**
     * Ajouter un inventaire
     *
     * Ce point de terminaison permet d'ajouter un inventaire.
    *@bodyParam store_uuid string required UUID du magasin
     * @bodyParam title string required Le titre de l'inventaire.
     * @bodyParam description string nullable La description de l'inventaire.
     * @bodyParam started_at datetime nullable La date de début de l'inventaire.
     * @bodyParam completed_at datetime nullable La date de fin de l'inventaire.
     * @bodyParam validated_at datetime nullable La date de validation de l'inventaire.
     * @bodyParam inventory_date datetime nullable La date de l'inventaire.
     * @bodyParam status string nullable Le statut de l'inventaire.
     * @authenticated
     */
    public function store(StoreInventoryRequest $request)
    {
        $validated_data = $request->validated();

        $category = $this->inventory_service->createInventory($validated_data);

        return createdResponse('Inventaire ajoutée avec succès', new InventoryListResource($category));
    }

    /**
     * Obtenir le détail d'un inventaire
     *
     * Ce point de terminaison permet d'avoir le détail d'un inventaire.
     * @bodyParam store_uuid string required UUID du magasin
     * @bodyParam title string required Le titre de l'inventaire.
     * @bodyParam description string nullable La description de l'inventaire.
     * @bodyParam started_at datetime nullable La date de début de l'inventaire.
     * @bodyParam completed_at datetime nullable La date de fin de l'inventaire.
     * @bodyParam validated_at datetime nullable La date de validation de l'inventaire.
     * @bodyParam inventory_date datetime nullable La date de l'inventaire.
     * @bodyParam status string nullable Le statut de l'inventaire.
     * @authenticated
     *
     * @param  mixed  $uuid
     * @return void
     */
    public function show(Inventory $inventory)
    {
        return successResponse('Détail de l\'inventaire', new InventoryResource($inventory));
    }

    /**
     * Obtenir la mise à jour d'un inventaire
     *
     * Ce point de terminaison permet de mettre à jour d'un inventaire.
     *
     * @authenticated
     *
     * @param  mixed  $uuid
     * @return void
     */
    public function update(UpdateInventoryRequest $request, Inventory $inventory)
    {
        $inventory = $this->inventory_service->updateInventory($inventory, $request->validated());

        return successResponse('Inventaire mis à jour avec succès', new InventoryResource($inventory));
    }

    /**
     * Obtenir la suppression d'un inventaire
     *
     * Ce point de terminaison permet de supprimer un inventaire.
     *
     * @authenticated
     *
     * @param  mixed  $uuid
     * @return void
     */
    public function destroy(Inventory $inventory)
    {
        $this->inventory_service->deleteInventory($inventory);

        return successResponse('Inventaire supprimé avec succès');
    }

    
    /**
     * Démarrer un inventaire
     *
     * Ce point de terminaison permet de mettre à jour l'état d'un inventaire à "en cours".
     *
     * @authenticated
     *
     * @param  Inventory $inventory L'inventaire à démarrer
     * @return \Illuminate\Http\JsonResponse
     */
    
    public function start(Inventory $inventory)
    {
        $this->inventory_service->startInventory($inventory);
        return successResponse('Inventaire démarré', new InventoryResource($inventory));
    }

    
    /**
     * Clôturer un inventaire
     *
     * Ce point de terminaison permet de mettre à jour l'état d'un inventaire à "clôturé".
     *
     * @authenticated
     *
     * @param  Inventory $inventory L'inventaire à clôturer
     * @return \Illuminate\Http\JsonResponse
     */
    public function complete(Inventory $inventory)
    {
        $this->inventory_service->completeInventory($inventory);
        return successResponse('Inventaire clôturé');
    }

    
    /**
     * Valider un inventaire
     *
     * Ce point de terminaison permet de mettre à jour l'état d'un inventaire à "validé".
     *
     * @authenticated
     *
     * @param Inventory $inventory L'inventaire à valider
     * @return \Illuminate\Http\JsonResponse
     */
    public function validate(Inventory $inventory)
    {
        $this->inventory_service->validateInventory($inventory);
        return successResponse('Inventaire validé – stock ajusté');
    }

    
    /**
     * Annuler un inventaire
     *
     * Ce point de terminaison permet d'annuler un inventaire.
     *
     * @authenticated
     *
     * @param Inventory $inventory L'inventaire à annuler
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancel(Inventory $inventory)
    {
        $this->inventory_service->cancelInventory($inventory);
        return successResponse('Inventaire annulé');
    }


}
