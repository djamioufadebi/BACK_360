<?php

namespace Modules\AbsenceManagement\Transformers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class AbsenceAttachmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
         $path = $this->file_path;

        return [
            'uuid'      => $this->uuid,
            'file_name' => $this->file_name,
            'file_type' => $this->file_type,
            'file_size' => $this->file_size,
            'file_path' => $path,
            'url'       => $path ? Storage::url($path) : null,

            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
