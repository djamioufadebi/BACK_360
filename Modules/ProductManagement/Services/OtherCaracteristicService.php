<?php

namespace Modules\ProductManagement\Services;

use App\Exceptions\BusinessRuleException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ProductManagement\Entities\OtherCaracteristic;
use Modules\ProductManagement\Repositories\Eloquent\OtherCaracteristicRepository;

class OtherCaracteristicService
{
    public function __construct(protected OtherCaracteristicRepository $other_caracteristic_repository) {}

    /**
     * createOtherCaracteristic
     *
     * @param  mixed  $data
     */
    public function createCaracteristic($data): OtherCaracteristic
    {
        return $this->other_caracteristic_repository->create($data);
    }

    /**
     * getCategoryByUuid
     *
     * @param  mixed $uuid
     * @return OtherCaracteristic
     */
    public function getCaracteristicByUuid($uuid): OtherCaracteristic
    {
        $caracteristic = $this->other_caracteristic_repository->findByUuid($uuid);
        if (! $caracteristic) {
            throw new ModelNotFoundException('Caractéristique non trouvée.');
        }

        return $caracteristic;
    }


    /**
     * updateCaracteristic
     *
     * @param  mixed $uuid
     * @param  mixed $data
     * @return OtherCaracteristic
     */
    public function updateCaracteristic($uuid, $data): OtherCaracteristic
    {
        $caracteristic = $this->getCaracteristicByUuid($uuid);
        $this->other_caracteristic_repository->update($caracteristic, $data);

        return $caracteristic;
    }
    

}
