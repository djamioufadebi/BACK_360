<?php

namespace Modules\FleetAndAssetManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FleetAndAssetManagement\Transformers\SparePartResource;
use Modules\FleetAndAssetManagement\Transformers\MaintenanceJobResource;

class MaintenanceJobSparePartResource extends JsonResource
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
            'maintenance_job_id'=>$this->maintenance_job_id,
            'maintenance_job'=>new MaintenanceJobResource($this->maintenance_job),
            'spare_part_id'=>$this->spare_part_id,
            'spare_part'=>new SparePartResource($this->spare_part),
            'description'=>$this->description,
            'quantity'=>$this->quantity,
            'unit_price'=>$this->unit_price,
            'total_price'=>$this->total_price,
            'created_at'=>$this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'=>$this->updated_at?->format('Y-m-d H:i:s'),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'editor' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
