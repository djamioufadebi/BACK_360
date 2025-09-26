<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Entities\StockRemoval;

interface StockRemovalRepositoryInterface
{
    /**
     * getStockRemovals
     *
     * @param  mixed $request
     * @return AnonymousResourceCollection
     */
    public function getStockRemovals(Request $request): AnonymousResourceCollection;
    
    /**
     * getStockRemovalByUuid
     *
     * @param  mixed $uuid
     * @return StockRemoval
     */
    public function getStockRemovalByUuid($uuid): StockRemoval;

    /**
     * create
     *
     * @param  mixed $data
     * @return StockRemoval
     */
    public function create($data): StockRemoval;

        
    /**
     * update
     *
     * @param  mixed $uuid
     * @param  mixed $data
     * @return StockRemoval
     */
    public function update($uuid, $data): StockRemoval;

        
    /**
     * delete
     *
     * @param  mixed $uuid
     * @return bool
     */
    public function delete($uuid): bool;


    public function setStatus(StockRemoval $stock_removal, $status): bool;
    
        
}