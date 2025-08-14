<?php

namespace Modules\AdministrativeManagement\Transformers\Announce;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'priority' => $this->priority,
            'category' => $this->category,
            'visibility_scope' => $this->visibility_scope,
            'target_departments' => $this->target_departments,
            'is_published' => $this->is_published,
            'is_active' => $this->is_active,
            'is_archived' => $this->is_archived,
            'published_by' => $this->published_by,
            'status' => $this->status,
            'file_path' => $this->file_path,
            'publish_at' => $this->publish_at ? Carbon::parse($this->publish_at)->format('Y-m-d H:i:s') : null,
            'expiration_date' => $this->expiration_date ? Carbon::parse($this->expiration_date)->format('Y-m-d H:i:s') : null,
            'created_at' => $this->created_at ? Carbon::parse($this->created_at)->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? Carbon::parse($this->updated_at)->format('Y-m-d H:i:s') : null,
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
        ];
    }
}
