<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FleetAndAssetManagement\Enums\PurposeType;
use Modules\FleetAndAssetManagement\Transformers\SiteResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;

class EquipmentMovementResource extends JsonResource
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
            'from_site' => new SiteResource($this->whenLoaded('fromSite')),
            'to_site' => new SiteResource($this->whenLoaded('toSite')),
            'driver' => new EmployeeResource($this->whenLoaded('driver')),
            'assigned_by'=>$this->assigned_by,
            'started_at'=>$this->started_at?->format('Y-m-d H:i:s'),
            'ended_at'=>$this->ended_at?->format('Y-m-d H:i:s'),
            'purpose'=>$this->purpose,
            'purpose_type' => PurposeType::getLabel($this->purpose_type),
            'odometer_start'=>$this->odometer_start,
            'odometer_end'=>$this->odometer_end,
            'horameter_start'=>$this->horameter_start,
            'horameter_end'=>$this->horameter_end,
            'fuel_used'=>$this->fuel_used,
            'notes'=>$this->notes,
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'editor' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
