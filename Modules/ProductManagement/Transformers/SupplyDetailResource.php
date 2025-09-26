<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class SupplyDetailResource extends JsonResource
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
            'supply_detail_uuid' => $this->uuid,
            'quantity' => $this->quantity,
            'unit_price' => $this->unit_price,   
            'sub_total' => $this->sub_total,
            'supply' => new SupplyResource($this->whenLoaded('supply')),
            'product' => new ProductResource($this->whenLoaded('product')),          
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
