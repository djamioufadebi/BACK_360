<?php

namespace Modules\AdministrativeManagement\Transformers\Event;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\AdministrativeManagement\Transformers\EventRecipientResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;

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
            'title' => $this->title,
            'description' => $this->description,
            'documents' => DocumentResource::collection($this->whenLoaded('document')),
            'type' => $this->type,
            'status' => $this->status,
            'is_started' => $this->is_started,
            'is_published' => $this->is_published,
            'published_at' => $this->published_at?->format('Y-m-d H:i:s'),
            'published_by' => $this->published_by,
            'observation' => $this->observation,
            'expiration_date' => $this->expiration_date?->format('Y-m-d H:i:s'),
            'is_cancelled' => $this->is_cancelled,
            'is_active' => $this->is_active,
            'is_archived' => $this->is_archived,
            'archived_by' => $this->archived_by,
            'location' => $this->location,
            'start_time' => $this->start_time?->format('Y-m-d H:i:s'),
            'end_time' => $this->end_time?->format('Y-m-d H:i:s'),
            'duration_minutes' => $this->duration_minutes,
            'participants_limit' => $this->participants_limit,
            'host_id' => $this->host_id,
            'event_tags' => $this->event_tags,
            'host' => new EmployeeResource($this->whenLoaded('host')),
            'recipients' => $this->whenLoaded('recipients') ? EmployeeResource::collection($this->whenLoaded('recipients')) : [],

            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
        ];
    }
}
