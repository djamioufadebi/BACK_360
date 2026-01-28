<?php

namespace Modules\TaskManagement\Transformers;

use Modules\TaskManagement\Enums\TaskStatus;
use Modules\TaskManagement\Enums\TaskPriority;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\TaskManagement\Transformers\SectionResource;

class TaskResource extends JsonResource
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
            'start_on' => $this->start_on?->format('Y-m-d H:i:s'),
            'due_on' => $this->due_on?->format('Y-m-d H:i:s'),
            'due_date' => $this->due_date?->format('Y-m-d H:i:s'),
            'is_archived' => $this->is_archived,
            'archived_at' => $this->archived_at?->format('Y-m-d H:i:s'),
            'is_completed' => $this->is_completed,
            'completed_at' => $this->completed_at?->format('Y-m-d H:i:s'),
            'priority' => isset($this->priority) ? $this->priority : null,
            'priority_label'  => isset($this->priority) ? TaskPriority::getLabel($this->priority) : null,
            'priority_color'  => isset($this->priority) ? TaskPriority::getColor($this->priority) : null,
            'priority_value'  => isset($this->priority) ? TaskPriority::getValue($this->priority) : null,

            'estimated_hours' => $this->estimated_hours,
            'order' => $this->order,
            'weight' => (double)$this->weight,
            'status' => isset($this->status) ? $this->status : null,
            'status_label' => isset($this->status) ? TaskStatus::getLabel($this->status) : null,
            'assignees' => EmployeeResource::collection($this->whenLoaded('assignees')),
            'parent_id' => $this->parent_id,
            'parent' => $this->whenLoaded('parent'),
            'children' => $this->whenLoaded('children'),
            'subtasks' => $this->whenLoaded('subtasks'),
            'blocking_tasks' => $this->whenLoaded('blockingTasks'),
            'blocked_tasks' => $this->whenLoaded('blockedTasks'),
            'comments' => $this->whenLoaded('comments'),
            'section' => new SectionResource($this->whenLoaded('section')),
            'task_tags' => $this->whenLoaded('taskTags'),
            'dependencies' => $this->whenLoaded('dependencies'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
