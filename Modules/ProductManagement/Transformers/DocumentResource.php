<?php

namespace Modules\ProductManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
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
            'document_title' => $this->document_title,
            'document_type' => $this->document_type, 
            'file_size' => $this->file_size,
            'document_path' => $this->document_path,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
