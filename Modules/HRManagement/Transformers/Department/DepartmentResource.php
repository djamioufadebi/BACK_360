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
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            //'employees' => EmployeeResource::collection($this->whenLoaded('employees')),
            'created_by' => new EmployeeResource($this->whenLoaded('creator')),
            'parent' => $this->whenLoaded('parent', function () {
                return [
                    'uuid' => $this->parent->uuid,
                    'name' => $this->parent->name,
                    'code' => $this->parent->code,
                ];
            }),
            // 'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            // 'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
        ];
    }
}
