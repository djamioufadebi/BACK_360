<?php

namespace Modules\ClientManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;

class ContentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $content = $this->content;
        if (is_string($content)) {
            $decoded = json_decode($content, true);
            // Si le décodage a réussi, on remplace la valeur
            if (json_last_error() === JSON_ERROR_NONE) {
                $content = $decoded;
            }
        }

        return [
            'uuid' => $this->uuid,
            'type' => $this->type,
            'title' => $this->title,
            'content' => $content,
            'summary' => $this->summary,
            'tags' => $this->tags,
            'status' => $this->status,
            'image_path' => $this->image_path,
            'url_link' => $this->url_link,
            'created_by' => new EmployeeResource($this->whenLoaded('creator')),
            'updated_by' => new EmployeeResource($this->whenLoaded('editor')),
            'views_count' => $this->views_count,
            'published_at' => $this->published_at,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
