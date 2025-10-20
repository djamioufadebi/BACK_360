<?php

namespace Modules\MailManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;

class MailNatureResource extends JsonResource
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
            'code' => $this->code,
            'name' => $this->name,
            'is_active' => $this->is_active,
            'position' => $this->position,
            'description' => $this->description,
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'updated_by' => new UserResource($this->whenLoaded('editor')),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'parent_id' => $this->parent_id,
            'parent' => new MailNatureResource($this->whenLoaded('parent')),
            'children' => MailNatureResource::collection($this->whenLoaded('children')),
        ];
    }
}
