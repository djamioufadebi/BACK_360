<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Product;
use Modules\ProductManagement\Entities\Store;
use Modules\ProductManagement\Entities\Tag;
use Modules\ProductManagement\Repositories\Contracts\ProductRepositoryInterface;
use Modules\ProductManagement\Services\StoreService;
use Modules\ProductManagement\Transformers\ProductResource;

class ProductRepository implements ProductRepositoryInterface
{

    public function __construct(
        protected OtherCaracteristicRepository $other_caracteristic_repository,
        protected StoreService $store_service
    ) {}

    /**
     * getAllProducts
     *
     * @param  mixed $request
     */
    public function getAllProducts(Request $request)
    {
        $query = Product::query();

        $query->with(['caracteristics', 'category', 'tags', 'documents', 'stores']);

        $products = customMultipleResearch(
            $query,
            $request->all(),
            ['name', 'description'],
            'category_id'
        );

        return $products;
    }

    /**
     * findByUuid
     *
     * @param  mixed  $uuid
     */
    public function findByUuid($uuid): Product
    {
        return Product::with('caracteristics', 'tags', 'documents')->where('uuid', $uuid)->first();
    }

     /**
     * findById
     *
     * @param  mixed  $id
     */
    public function findById($id): Product
    {
        return Product::with('caracteristics', 'tags', 'documents')->find($id);
    }

    /**
     * findBySlug
     *
     * @param  mixed  $slug
     */
    public function findBySlug($slug): Product
    {
        return Product::with('caracteristics', 'tags', 'documents')->where('slug', $slug)->first();
    }


    /**
     * create
     *
     * @param  mixed  $data
     */
    public function create($data): Product
    {
        return Product::create($data);
    }

    /**
     * update
     *
     * @param  mixed  $uuid
     * @param  mixed  $data
     */
    public function update(Product $product, $data): bool
    {
        $updated = $product->update($data);

        return $updated;
    }

    /**
     * delete
     *
     * @param  mixed  $uuid
     */
    public function delete(Product $product): bool
    {
        return $product->delete();
    }

    /**
     * syncTags
     *
     * @param  mixed $product
     * @param  mixed $tagIds
     * @return void
     */
    public function syncTags(Product $product, $tag_uuids)
    {
        // Convertit les uuids des étiquettes en ids avant insertion en base
        $tag_ids = Tag::whereIn('uuid', $tag_uuids)->pluck('id')->toArray();
        // Synchronisation
        $product->tags()->sync($tag_ids);
    }


    /**
     * affectProductToStore
     *
     * @param  mixed $product_uuid
     * @param  mixed $store_uuid
     * @param  mixed $stock
     * @return bool
     */
    public function affectProductToStore($product_uuid, $store_uuid, $stock): bool
    {
        $product = Product::where('uuid', $product_uuid)->firstOrFail();
        $store = Store::where('uuid', $store_uuid)->firstOrFail();

        // Ajout ou mise à jour du stock dans la table pivot
        $product->stores()->attach($store->id, ['stock' => $stock]);
        return true;
    }


    /**
     * updateProductStoreStock
     *
     * @param  mixed $product_uuid
     * @param  mixed $store_uuid
     * @param  mixed $stock
     * @return bool
     */
    public function updateProductStoreStock($product_uuid, $store_uuid, $stock): bool
    {
        $product = Product::where('uuid', $product_uuid)->firstOrFail();
        $store = Store::where('uuid', $store_uuid)->firstOrFail();

        // Mettre à jour la colonne 'stock' dans la table pivot
        $product->stores()->updateExistingPivot($store->id, ['stock' => $stock]);
        return true;
    }


    /**
     * detachProductFromStore
     *
     * @param  mixed $product_uuid
     * @param  mixed $store_uuid
     * @return bool
     */
    public function detachProductFromStore($product_uuid, $store_uuid): bool
    {
        $product = Product::where('uuid', $product_uuid)->firstOrFail();
        $store = Store::where('uuid', $store_uuid)->firstOrFail();

        $product->stores()->detach($store->id);
        return true;
    }

    public function affectManyProductsToStore($store_uuid, $products): bool
    {
        $store = $this->store_service->getStoreByUuid($store_uuid);

        $syncData = [];
        foreach ($products as $product) {
            // Assurez-vous que les clés correspondent aux noms de colonnes dans la table pivot
            $syncData[$product['product_id']] = ['stock' => $product['quantity']];
        }

        // `syncWithoutDetaching` met à jour les existants et ajoute les nouveaux
        // sans détacher ceux qui ne sont pas dans $syncData.
        // Si vous voulez remplacer complètement l'inventaire fourni, utilisez `sync($syncData)`
        $store->products()->syncWithoutDetaching($syncData);

        return true;
    }

    
    // Récupère tous les produits en catalogue dont la catégorie n'est pas en catalogue.
    public function getStandaloneProducts($categoryIds): Collection
    {
        return Product::where('is_in_catalog', true)
            ->whereNotIn('category_id', $categoryIds)
            ->get();
    }
}
