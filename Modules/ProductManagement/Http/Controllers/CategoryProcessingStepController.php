<?php

namespace Modules\ProductManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ProductManagement\Entities\Category;
use Modules\ProductManagement\Http\Requests\Category\StoreProcessingStepRequest;
use Modules\ProductManagement\Http\Requests\Category\UpdateProcessingStepRequest;
use Modules\ProductManagement\Services\CategoryProcessingStepService;

/**
 * @group Etapes de traitement - Catégories
 *
 * Ces points de terminaisons permettent de gérer les étapes de traitement d'une catégorie.
 */
class CategoryProcessingStepController extends Controller
{
    public function __construct(protected CategoryProcessingStepService $processing_step_service) {}

    /**
     * Obtenir les étapes de traitement d'une catégorie
     * 
     * Récupère toutes les étapes de traitement d'une catégorie spécifique.
     *     
     * @authenticated
     */
    public function index(Category $category)
    {
        $steps = $this->processing_step_service->getSteps($category);
        return successResponse('Liste des étapes de traitement', $steps);
    }


    /**
     * Obtenir le détail d'une étape de traitement
     *
     * Ce point de terminaison permet d'avoir le détail d'une étape de traitement pour une catégorie.
     *
     * @authenticated
     */
    public function show(Category $category, $step_uuid)
    {
        $step = $this->processing_step_service->getStepByUuid($category, $step_uuid);
        return successResponse('Détail de l\'étape de traitement', $step);
    }

    /**
     * Ajouter une étape de traitement à une catégorie
     *
     * Ce point de terminaison permet d'ajouter une étape de traitement à une categorie.
     *
     * @authenticated
     *
     */
    public function store(StoreProcessingStepRequest $request, Category $category)
    {
        $category = $this->processing_step_service->addStep($category, $request->validated());
        // Retourne toutes les étapes pour que le client puisse mettre à jour
        return createdResponse('Étape de traitement ajoutée avec succès', $category->processing_steps);
    }


    /**
     * Obtenir la mise à jour d'une étape de traitement
     *
     * Ce point de terminaison permet de mettre à jour une étape de traitement pour une categorie.
     *
     * @authenticated
     *
     */
    public function update(UpdateProcessingStepRequest $request, Category $category, $step_uuid)
    {
        $category = $this->processing_step_service->updateStep($category, $step_uuid, $request->validated());
        // Retourne toutes les étapes de la catégorie
        return successResponse('Étape de traitement mise à jour avec succès', $category->processing_steps);
    }


    /**
     * Obtenir la suppression d'une étape de traitement
     *
     * Ce point de terminaison permet de supprimer une étape de traitement pour une catégorie.
     *
     * @authenticated
     * 
     */
    public function destroy(Category $category, string $step_uuid)
    {
        $category = $this->processing_step_service->deleteStep($category, $step_uuid);
        // Retourne toutes les étapes restantes pour que le client puisse mettre à jour son UI
        return successResponse('Étape de traitement supprimée avec succès', $category->processing_steps);
    }

    /**
     * Réordonner les étapes de traitement pour une catégorie.
     *
     * Ce point de terminaison permet de reordonner les étape de traitement pour une catégorie.
     *
     * @authenticated
     *
     */
    public function reorder(Request $request, Category $category)
    {
        $request->validate([
            'ordered_step_uuids' => ['required', 'array'],
            // Assure que chaque élément est un UUID
            'ordered_step_uuids.*' => ['required', 'string', 'uuid'],
        ]);

        $category = $this->processing_step_service->reorderSteps($category, $request->input('ordered_step_uuids'));
        return successResponse('Ordre des étapes mis à jour avec succès', $category->processing_steps);
    }
}
