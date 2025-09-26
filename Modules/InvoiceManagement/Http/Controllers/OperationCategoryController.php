<?php

namespace Modules\InvoiceManagement\Http\Controllers;


use Illuminate\Routing\Controller;
use Modules\InvoiceManagement\Entities\OperationCategory;
use Modules\InvoiceManagement\Http\Requests\OperationCategoryRequest;
use Modules\InvoiceManagement\Services\OperationCategoryService;
use Modules\InvoiceManagement\Transformers\OperationCategoryResource;

/**
 * @group Gestion des Catégories d'opération  
 *
 * Ces points de terminaisons permettent de gérer les catégories d'opération.
 */
class OperationCategoryController extends Controller
{
    public function __construct(protected OperationCategoryService $operation_category_service) {}

    /**
     * Obtenir toutes les catégories d'opération
     *
     * Ce point de terminaison permet d'accéder à la liste des catégories d'opération.
     *
     * @authenticated
     */
    public function index()
    {
        $operation_categories = $this->operation_category_service->getAllOperationCategories();
        return successResponse('Liste des catégories d\'opération', OperationCategoryResource::collection($operation_categories));
    }

    /**
     * Ajouter une catégorie d'opération
     *
     * Ce point de terminaison permet d'ajouter une catégorie d'opération.
     * 
     * @authenticated
     *
     */
    public function store(OperationCategoryRequest $request)
    {
        $operation_category = $this->operation_category_service->createOperationCategory($request->validated());
        return createdResponse('Catégorie d\'opération créée avec succès', new OperationCategoryResource($operation_category));
    }


    /**
     * Obtenir la mise à jour d'une catégorie d'opération
     *
     * Ce point de terminaison permet d'avoir le détail d'une catégorie d'opération.
     *
     * @authenticated
     *
     */
    public function update(OperationCategoryRequest $request, OperationCategory $operation_category)
    {
        $operation_category = $this->operation_category_service->updateOperationCategory($operation_category, $request->validated());
        return successResponse('Catégorie d\'opération mise à jour avec succès');
    }

    /**
     * Obtenir la suppression d'une catégorie d'opération
     *
     * Ce point de terminaison permet de supprimer une catégorie d'opération.
     *
     * @authenticated
     */
    public function destroy(OperationCategory $operation_category)
    {
        $this->operation_category_service->deleteOperationCategory($operation_category);
        return successResponse('Catégorie d\'opération supprimée avec succès');
    }
}
