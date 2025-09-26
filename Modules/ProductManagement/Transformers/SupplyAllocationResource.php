<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class SupplyAllocationResource extends JsonResource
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
            'quantity_stored' => $this->quantity_stored,
            'quantity_after' => $this->quantity_after,
            'ugs' => $this->ugs,
            'store' => new StoreResource($this->whenLoaded('store')),
            'supply_detail' => new SupplyDetailResource($this->whenLoaded('supply_detail')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }

  
}
