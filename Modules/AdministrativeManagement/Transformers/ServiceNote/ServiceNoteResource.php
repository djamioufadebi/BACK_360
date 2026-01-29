<?php

namespace Modules\AdministrativeManagement\Transformers\ServiceNote;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class ServiceNoteResource extends JsonResource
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
            'title' => $this->title,
            'content' => $this->content,
            'audience_type' => $this->audience_type,
            'published_at' => $this->published_at?->format('Y-m-d H:i:s'),
            'is_published' => $this->is_published,
            'expiration_date' => $this->expiration_date?->format('Y-m-d H:i:s'),
            'status' => $this->status,
            'is_cancelled' => $this->is_cancelled,
            'cancelled_at' => $this->cancelled_at?->format('Y-m-d H:i:s'),
            'observation' => $this->observation,
            'documents' => DocumentResource::collection($this->whenLoaded('document')),
            'recipients' => EmployeeResource::collection($this->whenLoaded('recipients')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new EmployeeResource($this->whenLoaded('creator')),
            'updated_by' => new EmployeeResource($this->whenLoaded('updater')),
        ];
    }
}
