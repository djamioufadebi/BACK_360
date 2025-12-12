<?php

namespace Modules\ProductManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\ProductManagement\Entities\Inventory;
use Modules\ProductManagement\Entities\InventoryLine;
use Modules\ProductManagement\Services\InventoryLineService;
use Modules\ProductManagement\Transformers\InventoryLineResource;
use Modules\ProductManagement\Http\Requests\StoreInventoryLineRequest;
use Modules\ProductManagement\Http\Requests\UpdateInventoryLineRequest;

class InventoryLineController extends Controller
{
     public function __construct(protected InventoryLineService $inventory_line_service) {}

     /**
     * Obtenir toutes les lignes inventaires
     *
     * Ce point de terminaison permet d'accéder à la liste des lignes inventaires.
     *
     * @authenticated
     */
    public function index(Inventory $inventory, Request $request)
    {
        $categories = $this->inventory_line_service->getAllInventoryLines($inventory, $request);

        return successResponse('Liste des inventaires', InventoryLineResource::collection($categories));
    }

    /**
     * Ajouter une ligne inventaire
     *
     * Ce point de terminaison permet d'ajouter une ligne inventaire.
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
    public function store(Inventory $inventory ,StoreInventoryLineRequest $request)
    {
        $validated_data = $request->validated();

        $category = $this->inventory_line_service->createInventoryLine( $inventory, $validated_data);

        return createdResponse('Inventaire ajoutée avec succès', new InventoryLineResource($category));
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
    public function show(Inventory $inventory ,InventoryLine $inventory_line)
    {
        $inventory_line = $this->inventory_line_service->findById($inventory_line->id);
        return successResponse('Détail de la ligne inventaire', new InventoryLineResource($inventory_line));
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
    public function update(Inventory $inventory , InventoryLine $inventory_line, UpdateInventoryLineRequest $request,)
    {
        $inventory_line = $this->inventory_line_service->updateInventoryLine($inventory , $inventory_line, $request->validated());

        return successResponse('Ligne inventaire mise à jour avec succès', new InventoryLineResource($inventory_line));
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
    public function destroy(Inventory $inventory ,InventoryLine $inventory_line)
    {
        $this->inventory_line_service->deleteInventoryLine($inventory , $inventory_line);

        return successResponse('Ligne inventaire supprimé avec succès');
    }
}
