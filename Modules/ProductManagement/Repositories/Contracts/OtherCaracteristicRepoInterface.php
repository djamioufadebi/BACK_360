<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Modules\ProductManagement\Entities\OtherCaracteristic;
use Modules\ProductManagement\Entities\Product;

interface OtherCaracteristicRepoInterface
{
    /**
     * create
     *
     * @param  mixed  $data
     */
    public function create($data): OtherCaracteristic;

    
    /**
     * createMany
     *
     * @param  mixed $data
     * @return Collection
     */
    public function createMany($data): Collection;
    
    /**
     * findOtherCaracByUuid
     *
     * @param  mixed $uuid
     * @return OtherCaracteristic
     */
    public function findByUuid($uuid): OtherCaracteristic;

    
    /**
     * updateCaracteristic
     *
     * @param  mixed $other_caracteristic
     * @param  mixed $data
     * @return bool
     */
    public function update(OtherCaracteristic $other_caracteristic, $data): bool;

    /**
     * delete
     *
     * @param  mixed $caracteristic
     * @return bool
     */
    public function delete(OtherCaracteristic $caracteristic): bool;
            

    /**
     * deleteManyByUuids
     *
     * @param  mixed $uuids
     * @return int
     */
    public function deleteManyByUuids($uuids): int;

}
