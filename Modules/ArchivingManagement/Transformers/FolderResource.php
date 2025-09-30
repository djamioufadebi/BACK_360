<?php

namespace Modules\ArchivingManagement\Transformers;

use Modules\ArchivingManagement\Transformers\FileListResource;
use Modules\ArchivingManagement\Transformers\FolderListResource;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'name' => $this->name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'files' => FileListResource::collection($this->whenLoaded('files')),
            'children' => FolderListResource::collection($this->whenLoaded('children')),
            'parent' => $this->whenLoaded('parent', function () {
                return [
                    'uuid' => $this->parent->uuid,
                    'name' => $this->parent->name,
                ];
            }),
        ];
    }
}
