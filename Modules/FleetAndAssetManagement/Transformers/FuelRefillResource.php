<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;

class FuelRefillResource extends JsonResource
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
            'quantity'=>$this->quantity,
            'unit'=>$this->unit,
            'fuel_type'=>$this->fuel_type,
            'unit_price'=>$this->unit_price,
            'total_cost'=>$this->total_cost,
            'currency'=>$this->currency,
            'payment_method'=>$this->payment_method,
            'vendor_name'=>$this->vendor_name,
            'receipt_metadata'=>$this->receipt_metadata,
            'is_bulk_purchase'=>$this->is_bulk_purchase,
            'notes'=>$this->notes,
            'price_per_liter'=>$this->price_per_liter,
            'receipt_path'=>$this->receipt_path,
            'supplier'=>$this->supplier,
            'supplier'=> new ContactResource($this->whenLoaded('supplier')),
            'odometer_at_refill'=>$this->odometer_at_refill,
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'editor' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
