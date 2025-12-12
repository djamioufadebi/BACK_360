<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ProductManagement\Transformers\ProductResource;

class InventoryLineResource extends JsonResource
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
            'product' => new ProductResource($this->whenLoaded('product')),
            'system_quantity' => $this->system_quantity,
            'physical_quantity' => $this->physical_quantity,
            'difference' => $this->difference,
            'comment' => $this->comment,
            'is_adjusted' => $this->is_adjusted,
        ];
    }
}
