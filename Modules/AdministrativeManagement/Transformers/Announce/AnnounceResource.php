<?php

namespace Modules\AdministrativeManagement\Transformers\Announce;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class AnnounceResource extends JsonResource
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
            'slug' => $this->slug,
            'content' => $this->content,
            'priority' => $this->priority,
            'category' => $this->category,
            'visibility_scope' => $this->visibility_scope,
            'target_departments' => $this->target_departments,
            'is_published' => $this->is_published,
            'observation' => $this->observation,
            'is_cancelled' => $this->is_cancelled,
            'is_active' => $this->is_active,
            'is_archived' => $this->is_archived,
            'published_by' => $this->published_by,
            'publisher' => new UserResource($this->publishedBy),
            'status' => $this->status,
            'documents' => DocumentResource::collection($this->whenLoaded('document')),
            'publish_at' => $this->publish_at?->format('Y-m-d H:i:s'),
            'expiration_date' => $this->expiration_date?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'created_by' => new EmployeeResource($this->whenLoaded('creator'))
        ];
    }
}
