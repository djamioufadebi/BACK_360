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
            'id' => $this->id,
            'event_id' => $this->event_id,
            'employee_id' => $this->employee_id,
            'last_name' => $this->employee->last_name ?? null,
            'first_name' => $this->employee->first_name ?? null,
            'email' => $this->employee->email ?? null,
            'employee' => new EmployeeResource($this->whenLoaded('employee')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

        ];
    }
}
