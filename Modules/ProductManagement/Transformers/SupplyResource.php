<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class SupplyResource extends JsonResource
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
            'reference' => $this->reference,
            'supply_date' => $this->supply_date,
            'supplier' => $this->supplier,            
            'status' => $this->status,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'supply_details' => SupplyDetailResource::collection($this->whenLoaded('supply_details'))           
        ];
    }
}

