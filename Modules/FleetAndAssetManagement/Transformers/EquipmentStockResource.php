<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\ProductManagement\Transformers\StoreResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;

class EquipmentStockResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'uuid' => $this->uuid,
            'equipment_id' => $this->equipment_id,
            'equipment'    => EquipmentResource::make($this->whenLoaded('equipment')),
            'store_id'     => $this->store_id,
            'store'        => StoreResource::make($this->whenLoaded('store')),
            'quantity'     => $this->quantity,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
