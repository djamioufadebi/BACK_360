<?php

namespace Modules\ProductManagement\Http\Controllers\Public;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ProductManagement\Entities\Category;
use Modules\ProductManagement\Services\CatalogService;
use Modules\ProductManagement\Services\CategoryService;
use Modules\ProductManagement\Transformers\CategoryResource;
use Modules\ProductManagement\Transformers\MenuCategoryResource;

/**
 * @group Gestion des Produits - Public
 *
 * Ces points de terminaisons permettent de gérer les produits du côté des clients.
 */
class PublicCategoryController extends Controller
{
    public function __construct(
        protected CategoryService $category_service,
        protected CatalogService $catalog_service
    ) {}

    /**
     * Obtenir toutes les categories
     *
     * Ce point de terminaison permet d'accéder à la liste des categories pour les clients.
     *
     */
    public function index(Request $request)
    {
        $categories = $this->category_service->getAllCategories($request);
        return successResponse('Liste des catégories', CategoryResource::collection($categories));
    }

    /**
     * Obtenir le menu
     *
     * Ce point de terminaison permet d'accéder à la liste des categories du menu.
     *
     */
    public function getMenuCategories()
    {
        $categories = $this->category_service->getMenuCategories();
        return successResponse('Menu', MenuCategoryResource::collection($categories));
    }


    /**
     * Obtenir le détail d'une catégorie
     *
     * Ce point de terminaison permet d'avoir le détail d'une catégorie.
     *
     *
     * @param  mixed $slug
     * @return void
     */
    public function show(Category $category)
    {
        $category = $this->category_service->getCategoryBySlug($category->slug);
        return successResponse('Détail', new CategoryResource($category));
    }

    /**
     * Obtenir le catalogue
     *
     * Ce point de terminaison permet d'accéder à la liste des categories et produits du catalogue.
     *
     */
    public function catalog()
    {
        $catalog_data = $this->catalog_service->getCatalogData();

        return successResponse('catalog_data', $catalog_data);
    }
}
