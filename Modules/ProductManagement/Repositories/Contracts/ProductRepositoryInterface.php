<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Entities\Product;

interface ProductRepositoryInterface
{
        
    /**
     * Doit implémenter la méthode de récupération des produits
     *
     * @param  mixed $request
     */
    public function getAllProducts(Request $request);

    /**
     * Doit implémenter la méthode de récupération d'un produit par son uuid
     *
     * @param  mixed  $uuid
     */
    public function findByUuid($uuid): Product;

    /**
     * Doit implémenter la méthode de récupération d'un produit par son id
     *
     * @param  mixed  $id
     */
    public function findById($id): Product;

    /**
     * Doit implémenter la méthode de récupération d'un produit par son slug
     *
     * @param  mixed  $slug
     */
    public function findBySlug($slug): Product;



    /**
     * Doit implémenter la méthode de création d'un produit
     *
     * @param  mixed $data
     * @return Product
     */
    public function create($data): Product;

      
     
    /**
     * Doit implémenter la méthode de mise à jour d'un produit
     *
     * @param  mixed $product
     * @param  mixed $data
     * @return bool
     */
    public function update(Product $product, $data): bool;

        
       
    /**
     * Doit implémenter la méthode de suppression d'un produit
     *
     * @param  mixed $product
     * @return bool
     */
    public function delete(Product $product): bool;

          
    /**
     * Doit implémenter la méthode de synchronisation des étiquettes avec un produit.
     *
     * @param  mixed $product
     * @param  mixed $tagIds
     * @return void
     */
    public function syncTags(Product $product, $tagIds);

   
}
