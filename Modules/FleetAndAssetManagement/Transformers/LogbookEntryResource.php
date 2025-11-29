<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FleetAndAssetManagement\Transformers\SiteResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;

class LogbookEntryResource extends JsonResource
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
            'driver_id'=>$this->driver_id,
            'driver' => new EmployeeResource($this->whenLoaded('driver')),
            'log_date'=>$this->log_date?->format('Y-m-d'),
            'site_id'=>$this->site_id,
            'site' => new SiteResource($this->whenLoaded('site')),
            'destination'=>$this->destination,
            'work_performed'=>$this->work_performed,
            'equipment' => new EquipmentResource($this->whenLoaded('equipment')),
            'odometer_start'=>$this->odometer_start,
            'odometer_end'=>$this->odometer_end,
            'horameter_start'=>$this->horameter_start,
            'horameter_end'=>$this->horameter_end,
            'fuel_added_liters'=>$this->fuel_added_liters,
            'fuel_price_per_liter'=>$this->fuel_price_per_liter,
            'fuel_cost'=>$this->fuel_cost,
            'observations'=>$this->observations,
            'anomaly_reported'=>(bool)$this->anomaly_reported,
            'signature'=>$this->signature,
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'editor' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
