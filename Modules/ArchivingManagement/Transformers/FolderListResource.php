<?php

namespace Modules\ArchivingManagement\Transformers;

use Modules\ArchivingManagement\Transformers\FileListResource;
use Illuminate\Http\Resources\Json\JsonResource;

class FolderListResource extends JsonResource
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
            'name' => $this->name,
            'notes' => $this->notes, 
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
