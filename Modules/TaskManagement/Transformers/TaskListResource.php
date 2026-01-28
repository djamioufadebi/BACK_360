<?php

namespace Modules\TaskManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class TaskListResource extends JsonResource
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
            'assignees' => EmployeeResource::collection($this->whenLoaded('assignees')),
            'start_on' => $this->start_on?->format('Y-m-d H:i:s'),
            'due_on' => $this->due_on?->format('Y-m-d H:i:s'),
            'is_completed' => $this->is_completed,
            'completed_at' => $this->completed_at?->format('Y-m-d H:i:s'),
            'is_archived' => $this->is_archived,
            'archived_at' => $this->archived_at?->format('Y-m-d H:i:s'),
            'priority' => $this->priority,
            'order' => $this->order,
            'parent_id' => $this->parent_id,
            'parent' => new TaskResource($this->whenLoaded('parent')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),

            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }

}
