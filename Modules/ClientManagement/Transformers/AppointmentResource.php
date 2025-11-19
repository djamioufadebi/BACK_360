<?php

namespace Modules\ClientManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ClientManagement\Transformers\ProspectingResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class AppointmentResource extends JsonResource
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
            'appointment_date' => $this->appointment_date->format('Y-m-d H:i:s'),
            'place' => $this->place,
            'subject' => $this->subject,
            'status' => $this->status,
            'is_active' => $this->is_active,
            'prospecting' => new ProspectingResource($this->whenLoaded('prospecting')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
             'created_by' => new EmployeeResource($this->whenLoaded('creator')),
            'updated_by' => new EmployeeResource($this->whenLoaded('editor')),

        ];
    }
}
