<?php

namespace Modules\ClientManagement\Transformers;

use Modules\ClientManagement\Entities\Client;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\FileManagement\Transformers\DocumentResource;
use Modules\MailManagement\Entities\Contact;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $clients = [];
        if (!empty($this->recipients) && is_array($this->recipients)) {
            $clients = Contact::whereIn('id', $this->recipients)->get();
        }
        return [
            'uuid' => $this->uuid,
            'object' => $this->object,
            'content' => $this->content,
            'sent_at' => $this->sent_at?->format('Y-m-d H:i:s'),
            'is_published' => $this->is_published,
            'recipients' => ClientResource::collection($clients),
            'created_by' => new UserResource($this->whenLoaded('creator')),
            'segment_uuid' => $this->whenLoaded('segment', function () {
                return $this->segment->uuid;
            }),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'documents' => DocumentResource::collection($this->whenLoaded('documents')),
        ];
    }
}
