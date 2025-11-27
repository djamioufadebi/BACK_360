<?php

namespace Modules\TaskManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\TaskManagement\Transformers\SectionResource;
use Modules\HRManagement\Transformers\Department\DepartmentResource;

class TaskPlanningResource extends JsonResource
{
    
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        //il est calculé en additionnant les poids de toutes les tâches de toutes sections de tout le planning, dynamiquement
        //Aide-moi à le calculer
        $execution_rate = $this->execution_rate;
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'description' => $this->description,
            'start_date' => $this->start_date?->format('Y-m-d H:i:s'),
            'due_date' => $this->due_date?->format('Y-m-d H:i:s'),
            'status' => $this->status,
            'color' => $this->color,
            'is_private' => $this->is_private,
            'is_active' => $this->is_active,
            'execution_rate' => $execution_rate,
            'is_completed' => $this->is_completed,
            'completed_at' => $this->completed_at?->format('Y-m-d H:i:s'),
            'owner' => new UserResource($this->whenLoaded('owner')),
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'sections' => SectionResource::collection($this->whenLoaded('sections')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'editor' => new UserResource($this->whenLoaded('editor')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
