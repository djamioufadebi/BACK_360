<?php

namespace Modules\ClientManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\ClientManagement\Enums\BannerLocations;
use Modules\ClientManagement\Enums\BannerTypes;
use Modules\ProductManagement\Transformers\DocumentResource;

class BannerResource extends JsonResource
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
            'type' => BannerTypes::getLabel($this->type),
            'location' => BannerLocations::getLabel($this->location),
            'content' => $this->content,
            'status' => $this->status,
            'image_path' => $this->image_path,
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
