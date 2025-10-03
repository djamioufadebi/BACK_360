<?php

namespace Modules\TaskManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;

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
            
            'assignees' => UserResource::collection($this->whenLoaded('assignees')),
            
            'due_on' => $this->due_on,
            'is_completed' => $this->is_completed,
            'completed_at' => $this->completed_at,
            'priority' => $this->priority,
            'order' => $this->order,
            'parent_id' => $this->parent_id,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }
    // public function toArray($request)
    // {
    //     return [
    //         'uuid' => $this->uuid,
    //         'name' => $this->name,
    //         'description' => $this->description,
    //         'assignees' => UserResource::collection($this->whenLoaded('assignees')),
    //         'due_on' => $this->due_on,
    //         'is_completed' => $this->is_completed,
    //         'completed_at' => $this->completed_at,
    //         'priority' => $this->priority,
    //         'order' => $this->order,
    //         'parent_id' => $this->parent_id,
    //         'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
    //         'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
    //         'created_by' => UserResource::collection($this->whenLoaded('creator')),
    //         'updated_by' => UserResource::collection($this->whenLoaded('editor')),
    //     ];
    // }
}
