<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ProductManagement\Transformers\ProductResource;

class StockExitRequestItemResource extends JsonResource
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
            // 'product' => new ProductResource($this->whenLoaded('product')),
            'requested_quantity' => $this->requested_quantity,
            'delivered_quantity' => $this->delivered_quantity,
            'comment' => $this->comment,
            'batch_number' => $this->batch_number,
            'expiry_date' => $this->expiry_date?->format('Y-m-d'),
            // 'product' => $this->product ? new ProductResource($this->product) : null,
        ];
    }
}
