<?php

namespace Modules\HRManagement\Transformers\Department;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class DepartmentResource extends JsonResource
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
            'code' => $this->code,
            'description' => $this->description,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'employees' => EmployeeResource::collection($this->whenLoaded('employees')),
            'responsible' => $this->employees->where('is_responsible', true)->first(),
            'created_by' => new EmployeeResource($this->whenLoaded('creator')),
            'parent' => $this->whenLoaded('parent', function () {
                return [
                    'uuid' => $this->parent->uuid,
                    'name' => $this->parent->name,
                    'code' => $this->parent->code,
                ];
            }),
        ];
    }
}
