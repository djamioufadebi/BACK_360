<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ProductManagement\Entities\Supply;
use Modules\ProductManagement\Entities\SupplyDetail;

interface SupplyRepositoryInterface
{
    /**
     * getSupplies
     *
     * @param  mixed $request
     * @return AnonymousResourceCollection
     */
    public function getSupplies(Request $request): AnonymousResourceCollection;

    /**
     * getSupplyByUuid
     *
     * @param  mixed $uuid
     * @return Supply
     */
    public function getSupplyByUuid($uuid): Supply;

    /**
     * getSupplyDetailByUuid
     *
     * @param  mixed $supply_detail_uuid
     * @return SupplyDetail
     */
    public function getSupplyDetailByUuid($supply_detail_uuid): SupplyDetail;


    /**
     * getSupplyDetailById
     *
     * @param  mixed $supply_detail_id
     * @return SupplyDetail
     */
    public function getSupplyDetailById($supply_detail_id): SupplyDetail;


    /**
     * create
     *
     * @param  mixed $data
     * @return Supply
     */
    public function create($data): Supply;


      
    /**
     * update
     *
     * @param  mixed $supply
     * @param  mixed $data
     * @return bool
     */
    public function update(Supply $supply, $data): bool;

    
    /**
     * cancel
     *
     * @param  mixed $supply
     * @return bool
     */
    public function cancel(Supply $supply): bool;


    /**
     * setSupplyStatus
     *
     * @param  mixed $supply
     * @param  mixed $status
     * @return bool
     */
    public function updateStatus(Supply $supply, $status): bool;

}
