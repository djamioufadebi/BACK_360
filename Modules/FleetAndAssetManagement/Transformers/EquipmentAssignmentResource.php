<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;

class EquipmentAssignmentResource extends JsonResource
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
            'equipment'=> [
                'uuid'=>$this->equipment?->uuid ?? null,
                'name'=>$this->equipment?->name ?? null,
            ],
            'assignable_type'=>$this->assignable_type,
            'assignable'=> $this->whenLoaded('assignable', function()
            {
                return $this->assignable;
            }),
            'assigned_at'=>$this->assigned_at?->format('Y-m-d H:i:s'),
            'returned_at'=>$this->returned_at?->format('Y-m-d H:i:s'),
            'horameter_start'=>$this->horameter_start,
            'horameter_end'=>$this->horameter_end,
            'odometer_start'=>$this->odometer_start,
            'odometer_end'=>$this->odometer_end,
            'notes'=>$this->notes,
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'editor' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
