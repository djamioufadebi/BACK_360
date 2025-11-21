<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;

class EquipmentResource extends JsonResource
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
            'id' => $this->id,
            'name' => $this->name,
            'brand' => $this->brand,
            'model' => $this->model,
            'serial_number' => $this->serial_number,
            'registration_number' => $this->registration_number,
            'status' => $this->status,
            'type' => $this->whenLoaded('type', function()
                { 
                    return [
                        'uuid'=>$this->type->uuid,
                        'name'=>$this->type->name]; 
                }),
            'location' => $this->whenLoaded('location', function()
                { 
                    return ['id'=>$this->location->id,
                    'name'=>$this->location->name]; 
                }),
            'hours_counter' => $this->hours_counter,
            'odometer' => $this->odometer,
            'metadata' => $this->metadata,
            'is_active' => (bool)$this->is_active,
            'documents' => DocumentResource::collection($this->whenLoaded('documents')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),

        ];
    }
}
