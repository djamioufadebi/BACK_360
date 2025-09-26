<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ProductManagement\Enums\SupplyRequestStatuses;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class SupplyRequestResource extends JsonResource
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
            'supply_request_date' => $this->supply_request_date,
            'subject' => $this->subject,            
            'description' => $this->description,            
            'status' => SupplyRequestStatuses::getLabel($this->status),
            'employee' => new EmployeeResource($this->whenLoaded('employee')),            
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
