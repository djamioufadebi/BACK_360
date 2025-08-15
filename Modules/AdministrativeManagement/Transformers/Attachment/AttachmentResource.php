<?php

namespace Modules\AdministrativeManagement\Transformers\Attachment;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AdministrativeManagement\Entities\MessageAttachment;

class AttachmentResource extends JsonResource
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
            'id' => $this->id,
            'uuid' => $this->uuid,
            'message_id' => $this->message_id,
            'file_path' => $this->file_path,
            'file_name' => $this->file_name ?? '',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    /**
     * Customize the response when the resource is a collection.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function with($request)
    {
        return [
            'success' => true,
            'message' => 'Données des pièces jointes récupérées avec succès',
        ];
    }
}
