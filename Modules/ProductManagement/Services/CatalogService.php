<?php

namespace Modules\ProductManagement\Services;

use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Repositories\Eloquent\CategoryRepository;
use Modules\ProductManagement\Repositories\Eloquent\ProductRepository;
use Modules\ProductManagement\Transformers\CategoryResource;
use Modules\ProductManagement\Transformers\ProductResource;

class CatalogService
{

    public function __construct(protected CategoryRepository $category_repository, protected ProductRepository $product_repository) {}

  
    public function getCatalogData(): array
    {
        // Récupère les catégories en catalogue avec leurs produits.
        $categories_in_catalog = $this->category_repository->getCategoriesInCatalog();

        // Extrait les ids des catégories.
        $category_ids_in_catalog = $categories_in_catalog->pluck('id')->toArray();

        // Récupère les produits qui sont en catalogue mais dont la catégorie n'y est pas.
        $products = $this->product_repository->getStandaloneProducts($category_ids_in_catalog);

        // Enlève les produits qui sont déjà en catalogue
        $products = $products->filter(function ($product) use ($categories_in_catalog) {
            foreach ($categories_in_catalog as $category) {
                if ($category->products->contains('id', $product->id)) {
                    return false;
                }
            }
            return true;
        });

        return [
            'categories' => CategoryResource::collection($categories_in_catalog),
            'products' => ProductResource::collection($products),
        ];
    }
}
