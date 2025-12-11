<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class FuelRefillListResource extends JsonResource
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
            'uuid'=>$this->uuid,
            'equipment' => new EquipmentResource($this->whenLoaded('equipment')),
            'date'=>$this->date?->format('Y-m-d'),
            'liters'=>$this->liters,
            'cost'=>$this->cost,
            'price_per_liter'=>$this->price_per_liter,
            'supplier'=>$this->supplier,
            'odometer_at_refill'=>$this->odometer_at_refill,
            'receipt_path'=>$this->receipt_path,
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
