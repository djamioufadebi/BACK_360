<?php

namespace Modules\AdministrativeManagement\Transformers\Event;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Modules\AdministrativeManagement\Enums\EventType;

class EventResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'subject' => $this->subject,
            'description' => $this->description,
            'type' => $this->type,
            'type_label' => EventType::getLabel($this->type),
            'status' => $this->status,
            'location' => $this->location,
            
            'organization' => $this->organization,
            'meeting_type' => $this->meeting_type,
            'feedback_link' => $this->feedback_link,
            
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
            
            'start_time' => $this->start_time?->format('Y-m-d H:i:s'),
            'end_time' => $this->end_time?->format('Y-m-d H:i:s'),
            
            'schedule_option' => $this->schedule_option,
            'event_schedule' => $this->event_schedule,
            
            'agenda_items' => $this->agenda_items,
            'decision_points' => $this->decision_points,
            
            // Relations Internes
            'trainer' => new EmployeeResource($this->whenLoaded('trainer')),
            'moderator' => new EmployeeResource($this->whenLoaded('moderator')),
            'report_writer' => new EmployeeResource($this->whenLoaded('reporter')),
            'host' => new EmployeeResource($this->whenLoaded('host')),
            
            // Données Externes 
            'external_moderator' => $this->external_moderator,
            'external_trainer' => $this->external_trainer,
            'external_participants' => $this->external_participants,
            
            'course_materials' => $this->course_materials,
            'duration_hours' => $this->duration_hours,
            'speakers' => $this->speakers,
            'registration_link' => $this->registration_link,
            'venue_details' => $this->venue_details,
            'theme' => $this->theme,
            'catering_provider' => $this->catering_provider,
            'custom_fields' => $this->custom_fields,
            'event_tags' => $this->event_tags,
            
            'documents' => DocumentResource::collection($this->whenLoaded('document')),
            'recipients' => $this->whenLoaded('recipients') ? EmployeeResource::collection($this->whenLoaded('recipients')) : [],
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator')),
        ];
    }
}