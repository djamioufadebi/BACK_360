<?php

namespace Modules\ProductManagement\Http\Controllers\Public;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\OrderManagement\Transformers\TemporaryCustomResource;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Http\Requests\Product\StoreProductRequest;
use Modules\ProductManagement\Services\ProductService;
use Modules\ProductManagement\Transformers\PublicProductResource;

/**
 * @group Gestion des Produits - Public
 *
 * Ces points de terminaisons permettent de gérer les produits du côté des clients.
 */
class PublicProductController extends Controller
{
    public function __construct(protected ProductService $product_service) {}

    /**
     * Obtenir tous les produits
     *
     * Ce point de terminaison permet d'accéder à la liste des produits pour les clients.
     *
     */
    public function index(Request $request)
    {
        $products = $this->product_service->getAllProducts($request);

        return successResponse('Liste des produits', PublicProductResource::collection($products));
    }

    /**
     * Ajouter un produit
     *
     * Ce point de terminaison permet d'ajouter un produit.
     *
     */
    public function store(StoreProductRequest $request)
    {
        $product = $this->product_service->createProduct($request->validated());
        return createdResponse('Produit créé avec succès', new PublicProductResource($product));
    }

    /**
     * Obtenir le détail d'un produit
     *
     * Ce point de terminaison permet d'avoir le détail d'un produit.
     *
     *
     * @param  int  $slug
     * @return Renderable
     */
    public function show(Product $product)
    {
        $product = $this->product_service->getProductBySlug($product->slug);
        return successResponse('Détail', new PublicProductResource($product));
    }


    public function resumeCustomization($token){
        $temporary_custom_data = $this->product_service->resumeCustomization($token);
        return successResponse('Données de personnalisation sauvegardées', new TemporaryCustomResource($temporary_custom_data));
    }


}
