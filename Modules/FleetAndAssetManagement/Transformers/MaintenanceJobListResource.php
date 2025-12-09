<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\FleetAndAssetManagement\Enums\MaintenanceJobStatus;

class MaintenanceJobListResource extends JsonResource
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
            'title'=>$this->title,
            'type'=>$this->type,
            'started_at'=>$this->started_at?->format('Y-m-d H:i:s'),
            'ended_at'=>$this->ended_at?->format('Y-m-d H:i:s'),
            'workshop'=>$this->workshop,
            'cost'=>$this->cost,
            'downtime_hours'=>$this->downtime_hours,
            'description'=>$this->description,
            'status'=>$this->status,
            'status_label'=>MaintenanceJobStatus::getLabel($this->status),
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
