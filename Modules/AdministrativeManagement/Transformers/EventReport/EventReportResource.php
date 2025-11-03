<?php

namespace Modules\AdministrativeManagement\Transformers\EventReport;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Modules\AdministrativeManagement\Transformers\Event\EventResource;

class EventReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'uuid' => $this->uuid,
            'event_id' => $this->event_id,
            'event' => new EventResource($this->whenLoaded('event')),            
            'follow_up_actions' => $this->follow_up_actions ?? [],
            'attendance_sheet' => $this->attendance_sheet ?? [],
            'discussion_points' => $this->discussion_points ?? [],
            'actual_schedule' => $this->actual_schedule ?? [],

            'decisions' => $this->decisions ?? [],           

            'participants_list' => $this->participants_list ?? [],
            'satisfaction_rating' => $this->satisfaction_rating ?? null,
            'feedback_summary' => $this->feedback_summary ?? null,
            'tags' => $this->tags ?? [],
            'status' => $this->status ?? null,
            'is_archived' => $this->is_archived,
            'archived_at' => $this->archived_at?->format('Y-m-d H:i:s'),
            'validated' => $this->validated,
            'validated_at' => $this->validated_at?->format('Y-m-d H:i:s'),
            'validated_by' => new UserResource($this->whenLoaded('validator')),
            'documents' => DocumentResource::collection($this->whenLoaded('document')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
        ];
    }
}
