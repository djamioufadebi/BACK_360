<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Entities\Category;

interface CategoryRepositoryInterface
{
        
    /**
     * Doit implémenter la méthode de récupération des catégories
     *
     * @param  mixed $request
     * @return AnonymousResourceCollection
     */
    public function getAllCategories(Request $request);

        
    /**
     * Doit implémenter la méthode de récupération d'une catégorie par son uuid
     *
     * @param  mixed $uuid
     * @return Category
     */
    public function findByUuid($uuid): Category;


    /**
     * Doit implémenter la méthode de récupération d'une catégorie par son uuid
     *
     * @param  mixed $id
     * @return Category
     */
    public function findById($id): Category;

    /**
     * Doit implémenter la méthode de récupération d'une catégorie par son slug
     *
     * @param  mixed $slug
     * @return Category
     */
    public function findBySlug($slug): Category;

        
    /**
     * Doit implémenter la méthode de création d'une catégorie
     *
     * @param  mixed $data
     * @return Category
     */
    public function create($data): Category;

         
    /**
     * Doit implémenter la méthode de mise à jour d'une catégorie
     *
     * @param  mixed $category
     * @param  mixed $data
     * @return bool
     */
    public function update(Category $category, $data): bool;

  
    /**
     * Doit implémenter la méthode de suppression d'une catégorie
     *
     * @param  mixed $category
     * @return bool
     */
    public function delete(Category $category): bool;

}
