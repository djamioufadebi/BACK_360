<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;
use Modules\FleetAndAssetManagement\Transformers\MaintenancePlanResource;

class MaintenanceJobResource extends JsonResource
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
            'equipment_id'=>$this->equipment_id,
            'equipment'=>new EquipmentResource($this->whenLoaded('equipment')),
            'maintenance_plan_id'=>$this->maintenance_plan_id,
            'maintenance_plan'=>new MaintenancePlanResource($this->whenLoaded('maintenance_plan')),
            'title'=>$this->title,
            'type'=>$this->type,
            'started_at'=>$this->started_at?->format('Y-m-d H:i:s'),
            'ended_at'=>$this->ended_at?->format('Y-m-d H:i:s'),
            'workshop'=>$this->workshop,
            'technician_id'=>$this->technician_id,
            'technician'=>new ContactResource($this->whenLoaded('technician')),
            'cost'=>$this->cost,
            'downtime_hours'=>$this->downtime_hours,
            'description'=>$this->description,
            'status'=>$this->status,
            'created_by'=>$this->created_by,
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'editor' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
