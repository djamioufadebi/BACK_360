<?php

namespace Modules\AdministrativeManagement\Transformers\Archiving;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class FolderResource extends JsonResource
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
            'name' => $this->original_name,
            'size_mb' => round($this->size_bytes / 1024 / 1024, 2),
            'mime_type' => $this->mime_type,
            'uploaded_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'folder_id' => $this->folder_id,
            'storage_path' => $this->storage_path,
            'uploaded_by' => new EmployeeResource($this->whenLoaded('uploader')),
        ];
    }
}
