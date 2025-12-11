<?php

namespace Modules\ProductManagement\Http\Controllers;

use App\Services\ElasticsearchService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Category;
use Modules\ProductManagement\Http\Requests\Category\StoreCategoryRequest;
use Modules\ProductManagement\Http\Requests\Category\UpdateCategoryRequest;
use Modules\ProductManagement\Http\Requests\ImportProductsJsonRequest;
use Modules\ProductManagement\Services\CategoryService;
use Modules\ProductManagement\Transformers\CategoryResource;

/**
 * @group Gestion des Produits - Admin
 *
 * Ces points de terminaisons permettent de gérer les produits du côté des administrateurs.
 */
class CategoryController extends Controller
{
    public function __construct(protected CategoryService $category_service) {}

    /**
     * Obtenir toutes les categories
     *
     * Ce point de terminaison permet d'accéder à la liste des categories pour les administrateurs.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $categories = $this->category_service->getAllCategories($request);

        return successResponse('Liste des catégories', CategoryResource::collection($categories));
    }

    /**
     * Ajouter une catégorie
     *
     * Ce point de terminaison permet d'ajouter une categorie.
     *
     * @authenticated
     */
    public function store(StoreCategoryRequest $request)
    {
        $validated_data = $request->validated();

        $category = $this->category_service->createCategory($validated_data);

        return createdResponse('Catégorie ajoutée avec succès', new CategoryResource($category));
    }

    /**
     * Obtenir le détail d'une catégorie
     *
     * Ce point de terminaison permet d'avoir le détail d'une catégorie.
     *
     * @authenticated
     *
     * @param  mixed  $uuid
     * @return void
     */
    public function show(Category $category)
    {
        return successResponse('Détail', new CategoryResource($category));
    }

    /**
     * Obtenir la mise à jour d'une categorie
     *
     * Ce point de terminaison permet de mettre à jour d'une categorie.
     *
     * @authenticated
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category = $this->category_service->updateCategory($category, $request->validated());

        return successResponse('Catégorie mise à jour avec succès', new CategoryResource($category));
    }

    /**
     * Obtenir la suppression d'une catégorie
     *
     * Ce point de terminaison permet de supprimer une catégorie.
     *
     * @authenticated
     *
     * @param  mixed  $uuid
     * @return void
     */
    public function destroy(Category $category)
    {
        $this->category_service->deleteCategory($category);

        return successResponse('Catégorie supprimée avec succès');
    }

    public function search(Request $request, ElasticsearchService $es)
    {
        try {

            $q = $request->input('q');
            if (elasticsearchIsActive()) {
                $result = $es->search('categories', [
                    'query' => [
                        'multi_match' => [
                            'query' => $q,
                            'fields' => ['name^3', 'description'],
                        ],
                    ],
                ]);

                $hits = $result['hits']['hits'] ?? [];

                return collect($hits)->pluck('_source');
            } else {
                // return $this->category_service->manualSearch($q);
            }
        } catch (\Throwable $e) {
            Log::error('Erreur ES : '.$e->getMessage());
        }
    }

    /**
     * @group Gestion des Produits
     * Import massif de produits (données JSON envoyées par le front)
     *
     * @authenticated
     *
     * @bodyParam products array required Tableau de produits à créer
     * @bodyParam products.*.reference string required Référence unique
     * @bodyParam products.*.name string required Nom du produit
     * @bodyParam products.*.price numeric required Prix HT
     */
    public function importProducts(Category $category, ImportProductsJsonRequest $request)
    {
        $validatedData = $request->validated();

        $result = $this->category_service->importProducts($category, $validatedData['products']);

        return successResponse('Produits importés avec succès', $result);
    }
}
