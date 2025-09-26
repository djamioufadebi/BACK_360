<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\ProductManagement\Entities\Store;

interface StoreRepositoryInterface
{    
    /**
     * getAllStores
     *
     * @param  mixed $request
     * @return AnonymousResourceCollection
     */
    public function getAllStores(Request $request): AnonymousResourceCollection;
    
    /**
     * getStoreByUuid
     *
     * @param  mixed $uuid
     * @return Store
     */
    public function getStoreByUuid($uuid): Store;

    /**
     * getStoreById
     *
     * @param  mixed $id
     * @return Store
     */
    public function getStoreById($id): Store;
        
    /**
     * create
     *
     * @param  mixed $data
     * @return Store
     */
    public function create($data): Store;

        
    /**
     * update
     *
     * @param  mixed $uuid
     * @param  mixed $data
     * @return Store
     */
    public function update($uuid, $data): Store;

        
    /**
     * delete
     *
     * @param  mixed $uuid
     * @return bool
     */
    public function delete(Store $store): bool;
    
        
    /**
     * getProductsInStore
     *
     * @param  mixed $storeUuid
     * @param  mixed $params
     * @return LengthAwarePaginator
     */
    public function getProductsInStore($storeUuid, $params = []);
}