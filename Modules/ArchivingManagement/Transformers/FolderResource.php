<?php

namespace Modules\ArchivingManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ArchivingManagement\Entities\Folder;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\ArchivingManagement\Transformers\FileListResource;
use Modules\ArchivingManagement\Transformers\FolderListResource;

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

        $parent_uuid = null;

        if ($this->parent_id) {
            $parent_folder = Folder::find($this->parent_id);
            if ($parent_folder) {
                $parent_uuid = $parent_folder->uuid;
            }
        }
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'notes' => $this->notes,
            'type' => 'folder',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
            'files' => FileListResource::collection($this->whenLoaded('files')),
            'children' => FolderListResource::collection($this->whenLoaded('childrenRecursive')),
            'parent_uuid' => $parent_uuid,
            'parent' => $this->whenLoaded('parent', function () {
                return [
                    'uuid' => $this->parent->uuid,
                    'name' => $this->parent->name,
                    'type' => 'folder',
                    'created_at' => $this->parent->created_at,
                    'updated_at' => $this->parent->updated_at,

                ];
            }),

        ];
    }
}
