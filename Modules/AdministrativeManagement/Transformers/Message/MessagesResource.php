<?php

namespace Modules\AdministrativeManagement\Transformers\Message;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AdministrativeManagement\Transformers\Attachment\AttachmentResource;

class MessagesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        /** @var Message $message */
        $message = $this->resource;

        return [
            'id' => $message->uuid,
            'discussion_id' => $message->discussion_id,
            'sender' => $message->sender ? [
                'id' => $message->sender->id,
                'name' => $message->sender->name ?? 'Inconnu',
            ] : null,
            'content' => $message->content,
            'read' => $message->read,
            'read_at' => $message->read_at,
            'sent_at' => $message->sent_at,
            'created_at' => $message->created_at,
            'updated_at' => $message->updated_at,

            'attachments' => AttachmentResource::collection($message->whenLoaded('attachments')),
            'created_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->created_by),
            'updated_by' => $this->when(auth()->check() && auth()->user()->hasRole('admin'), $this->updated_by),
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
            'message' => 'Données du message récupérées avec succès',
        ];
    }
}
