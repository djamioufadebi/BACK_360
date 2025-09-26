<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\Collection;
use Modules\ProductManagement\Entities\OtherCaracteristic;
use Modules\ProductManagement\Repositories\Contracts\OtherCaracteristicRepoInterface;

class OtherCaracteristicRepository implements OtherCaracteristicRepoInterface
{

    /**
     * create
     *
     * @param  mixed $data
     * @return OtherCaracteristic
     */
    public function create($data): OtherCaracteristic
    {
        return OtherCaracteristic::create($data);
    }

    /**
     * createMany
     *
     * @param  mixed $caracteristicsData
     * @return Collection
     */
    public function createMany($caracteristicsData): Collection
    {
        $createdCaracteristics = new Collection();
        foreach ($caracteristicsData as $caracteristic) {
            $createdCaracteristics->add($this->create($caracteristic));
        }
        return $createdCaracteristics;
    }

    /**
     * findOtherCaracByUuid
     *
     * @param  mixed $uuid
     * @return OtherCaracteristic
     */
    public function findByUuid($uuid): OtherCaracteristic
    {
        return OtherCaracteristic::where('uuid', $uuid)->first();
    }

    /**
     * updateCaracteristic
     *
     * @param  mixed $other_caracteristic
     * @param  mixed $data
     * @return bool
     */
    public function update(OtherCaracteristic $other_caracteristic, $data): bool
    {
        return $other_caracteristic->update($data);
    }

        
    /**
     * delete
     *
     * @param  mixed $caracteristic
     * @return bool
     */
    public function delete(OtherCaracteristic $caracteristic): bool
    {
        $caracteristic = $this->findByUuid($caracteristic->uuid);

        return $caracteristic->delete();
    }
       
        
    /**
     * deleteManyByUuids
     *
     * @param  mixed $uuids
     * @return int
     */
    public function deleteManyByUuids($uuids): int
    {
        return OtherCaracteristic::whereIn('uuid', $uuids)->delete();
    }
    
    
}
