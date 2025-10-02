<?php

namespace Modules\VisitorManagement\Transformers\Visit;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class VisitResource extends JsonResource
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
            'visitor_id' => $this->visitor_id,
            'employee_visited_id' => $this->employee_visited_id,
            'purpose' => $this->purpose,
            'checkin_time' => $this->checkin_time,
            'checkout_time' => $this->checkout_time,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'visitor' => new VisitorResource($this->whenLoaded('visitor')),
            'employee_visited' => new EmployeeResource($this->whenLoaded('employeeVisited')),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
