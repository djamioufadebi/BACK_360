<?php

namespace Modules\HRManagement\Transformers\Group;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class GroupResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            //'employees' => EmployeeResource::collection($this->whenLoaded('employees')),
            'created_by' => new EmployeeResource($this->whenLoaded('creator')),

            //'employee_count' => $this->whenLoaded('employees', fn() => $this->employees->count()),
        ];
    }
}
