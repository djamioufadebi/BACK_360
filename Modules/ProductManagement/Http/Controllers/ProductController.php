<?php

namespace Modules\ProductManagement\Http\Controllers;


use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Enums\ProductLocations;
use Modules\ProductManagement\Http\Requests\Product\StoreProductRequest;
use Modules\ProductManagement\Http\Requests\Product\UpdateProductRequest;
use Modules\ProductManagement\Repositories\Eloquent\ProductRepository;
use Modules\ProductManagement\Services\ProductService;
use Modules\ProductManagement\Transformers\ProductLocationResource;
use Modules\ProductManagement\Transformers\ProductResource;

/**
 * @group Gestion des Produits - Admin
 *
 * Ces points de terminaisons permettent de gérer les produits du côté des administrateurs.
 */
class ProductController extends Controller
{
    public function __construct(protected ProductService $product_service, protected ProductRepository $product_repository) {}

    /**
     * Obtenir tous les produits
     *
     * Ce point de terminaison permet d'accéder à la liste des produits pour les administrateurs.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $products = $this->product_service->getAllProducts($request);

        return successResponse('Liste des produits', ProductResource::collection($products));
    }

    /**
     * Ajouter un produit
     *
     * Ce point de terminaison permet d'ajouter un produit.
     *
     * @authenticated
     */
    public function store(StoreProductRequest $request)
    {
        $validated_data = $request->validated();

        $product = $this->product_service->createProduct($validated_data);

        return createdResponse('Produit créé avec succès', new ProductResource($product));
    }

    /**
     * Obtenir le détail d'un produit
     *
     * Ce point de terminaison permet d'avoir le détail d'un produit.
     *
     * @authenticated
     *
     * @param  int  $id
     * @return Renderable
     */
    public function show(Product $product)
    {
        // Charger si éventuellement pas chargé
        $product->loadMissing('tags', 'category', 'caracteristics', 'documents');
        return successResponse('Détail', new ProductResource($product));
    }


    /**
     * Obtenir la mise à jour d'un produit
     *
     * Ce point de terminaison permet de metre à jour un produit.
     *
     * @authenticated
     *
     * @param  mixed $request
     * @param  mixed $product
     * @return void
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $product = $this->product_service->updateProduct($product, $request->validated());
        // Personnaliser le type de produit mis à jour
        $type = ($product->category->product_type === 'ARTICLE') ? 'Article' : 'Service';
        return successResponse($type . ' mis à jour avec succès', new ProductResource($product));
    }


    /**
     * Obtenir la suppression d'un produit
     *
     * Ce point de terminaison permet de supprimer un produit.
     *
     * @authenticated
     * 
     * @param  mixed $uuid
     * @return void
     */
    public function destroy(Product $product)
    {
        $this->product_service->deleteProduct($product);
        return successResponse('Produit supprimé avec succès');
    }

    /**
     * Obtenir la liste des magasins où un produit est disponible
     * 
     * Ce point de terminaison permet d'afficher les magasins où un produit est disponible avec son stock.
     *
     * @authenticated
     * 
     */
    public function magasins(Product $product)
    {
        // Charge la relation 'magasins' et s'assure que le pivot 'stock' est disponible
        $product->load('stores');

        return ProductResource::make($product);
    }

    /**
     * Obtenir la liste emplacements des produits
     * 
     * Ce point de terminaison permet d'afficher les emplacements des produits.
     *
     * @authenticated
     * 
     */
    public function locations()
    {
        $locations = ProductLocations::toArray();

        $formatted_locations = [];
        foreach ($locations as $value => $label) {
            $formatted_locations[] = ['value' => $value, 'label' => $label];
        }

        return successResponse('Liste des emplacements', ProductLocationResource::collection($formatted_locations));
    }


    
}
