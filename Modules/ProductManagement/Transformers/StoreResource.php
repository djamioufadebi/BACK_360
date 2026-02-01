<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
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
            'location' => $this->location,
            'phone' => $this->phone,
            'country' => $this->country,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'products' => ProductStoreResource::collection($this->whenLoaded('products')),
            'assigned_employees' => $this->whenLoaded('assignedEmployees', function () {
                return $this->assignedEmployees->map(function ($employee) {
                    return [
                        'uuid' => $employee->uuid,
                        'first_name' => $employee->first_name,
                        'last_name' => $employee->last_name,
                        'email' => $employee->email,
                    ];
                });
            }),
        ];
    }
}
