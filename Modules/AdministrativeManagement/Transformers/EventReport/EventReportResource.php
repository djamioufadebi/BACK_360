<?php

namespace Modules\AdministrativeManagement\Transformers\EventReport;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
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
            'id' => $this->id,
            'uuid' => $this->uuid,
            'event_id' => $this->event_id,
            'event' => new EventResource($this->whenLoaded('event')),
            'summary' => $this->summary ?? null,
            'agenda_items' => $this->agenda_items ?? [],
            'decisions' => $this->decisions ?? [],
            'participants_list' => $this->participants_list ?? [],
            'satisfaction_rating' => $this->satisfaction_rating ?? null,
            'feedback_summary' => $this->feedback_summary ?? null,
            'follow_up_actions' => $this->follow_up_actions ?? [],
            'tags' => $this->tags ?? [],
            'status' => $this->status ?? null,
            'document_path' => $this->document_path ?? null,
            'attendance_sheet' => $this->attendance_sheet ?? null,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i:s') : null,
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
        ];
    }
}
