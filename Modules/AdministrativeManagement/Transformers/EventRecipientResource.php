<?php

namespace Modules\AdministrativeManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class EventRecipientResource extends JsonResource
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
            'event_id' => $this->event_id,
            'employee_id' => $this->employee_id,
            'employee' => $this->whenLoaded('employee') ? new EmployeeResource($this->employee) : null,
            
            'seen_at' => $this->seen_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
