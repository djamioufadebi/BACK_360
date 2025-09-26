<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use App\Traits\DynamicFilterable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Modules\ProductManagement\Entities\Category;
use Modules\ProductManagement\Repositories\Contracts\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    //use DynamicFilterable;

    public function getAllCategories(Request $request)
    {
        $query = Category::query();

        // Charger les relations nécessaires
        $query->with(['childrenRecursive.parent', 'products', 'parent']);

        // $filterConfig = [
        //     'filter_text' => [
        //         'champs' => ['name', 'description'],
        //     ],
        //     'filter_equals' => [
        //         'champs' => ['id', 'parent_id'],
        //     ],

        // ];


        return $query->paginate($request->per_page);
        //return $this->applyFiltersAndPaginate($request, $query, $filterConfig);
        //return $this->applyFilters($request, $query);
    }

    /**
     * Retourne la liste des catégories n'ayant pas de parent_id et leurs enfants directs
     *
     * @param  mixed  $uuid
     */
    public function getMenuCategories()
    {
        return Category::whereNull('parent_id')
            ->with('children')
            ->get();
    }

    /**
     * Retourne une catégorie par son uuid
     *
     * @param  mixed  $uuid
     */
    public function findByUuid($uuid): Category
    {
        return Category::with(['products', 'childrenRecursive'])->where('uuid', $uuid)->first();
    }

    /**
     * Retourne une catégorie par son id
     *
     * @param  mixed  $id
     */
    public function findById($id): Category
    {
        return Category::with(['products', 'childrenRecursive'])->find($id);
    }

    /**
     * Retourne une catégorie par son slug
     *
     * @param  mixed  $slug
     */
    public function findBySlug($slug): Category
    {
        return Category::with(['products', 'childrenRecursive'])->where('slug', $slug)->first();
    }

    /**
     * Retourne une catégorie après création
     *
     * @param  mixed  $data
     */
    public function create($data): Category
    {
        return Category::create($data);
    }


    /**
     * Retourne une catégorie après mise à jour
     *
     * @param  mixed $category
     * @param  mixed $data
     * @return bool
     */
    public function update(Category $category, $data): bool
    {
        $updated = $category->update($data);

        return $updated;
    }

    /**
     * Retourne une valeur booléenne suite à la suppression
     *
     * @param  mixed $category
     * @return bool
     */
    public function delete(Category $category): bool
    {
        return $category->delete();
    }

    // Récupère toutes les catégories qui sont en catalogue, avec leurs produits en catalogue.
    public function getCategoriesInCatalog(): Collection
    {
        return Category::where('is_in_catalog', true)
            ->with('products')
            ->get();
    }
    // public function getCategoriesInCatalog(): Collection
    // {
    //     return Category::where('is_in_catalog', true)
    //         ->with(['products' => function ($query) {
    //             $query->where('is_in_catalog', true);
    //         }])
    //         ->get();
    // }
}
