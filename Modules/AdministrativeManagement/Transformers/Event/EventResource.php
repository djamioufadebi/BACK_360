<?php

namespace Modules\AdministrativeManagement\Transformers\Event;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class EventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'uuid' => $this->uuid,
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'status' => $this->status,
            'location' => $this->location,
            // Utilisation de start_time et end_time conformes à la migration
            'start_time' => $this->start_time ? $this->start_time->format('Y-m-d H:i:s') : null,
            'end_time' => $this->end_time ? $this->end_time->format('Y-m-d H:i:s') : null,
            'duration_minutes' => $this->duration_minutes,
            'participants_limit' => $this->participants_limit,
            'host_id' => $this->host_id,
            'event_tags' => $this->event_tags,
            'host' => new EmployeeResource($this->whenLoaded('host')),
            // Gestion explicite du cas sans participants
            'recipients' => $this->whenLoaded('recipients', function () {
                return $this->recipients->isEmpty() ? [] : EmployeeResource::collection($this->recipients);
            }, []),
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i:s') : null,
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
        ];
    }
}
