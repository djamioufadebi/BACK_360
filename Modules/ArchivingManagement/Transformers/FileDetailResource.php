<?php

namespace Modules\ArchivingManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;

class FileDetailResource extends JsonResource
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
            'department_id' => $this->department_id,
            'folder_id' => $this->folder_id,
            'uploaded_by' => $this->uploaded_by,
            'original_name' => $this->original_name,
            'storage_path' => $this->storage_path,
            'size_bytes' => $this->size_bytes,
            'mime_type' => $this->mime_type,
            'is_archived' => $this->is_archived,
            'archived_at' => $this->archived_at,
            'uploaded_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('uploader')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'updated_by' => new UserResource($this->whenLoaded('uploader')),
        ];
    }
}
