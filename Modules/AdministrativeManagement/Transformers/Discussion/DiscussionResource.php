<?php

namespace Modules\AdministrativeManagement\Transformers\Discussion;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\AdministrativeManagement\Transformers\Message\MessagesResource;
use Modules\AdministrativeManagement\Transformers\Attachment\AttachmentResource;

class DiscussionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {

        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'is_active' => $this->is_active,
            'is_archived' => $this->is_archived,
            'archived_at' => $this->archived_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'employee_count' => $this->whenLoaded('employees', fn() => $this->employees->count()),
            'employees' => $this->when(
                $this->relationLoaded('employees'),
                fn() => EmployeeResource::collection($this->employees)
            ),
            'message_count' => $this->messages()->count(),
            'unread_message_count' => $this->messages()->where('read', false)->count(),
            'unread_messages' => $this->whenLoaded('messages', fn() => MessagesResource::collection($this->messages()->where('read', false)->get())),
            'all_messages' => $this->when(
                $this->relationLoaded('messages'),
                fn() => MessagesResource::collection($this->messages)
            ),
            //'attachments' => AttachmentResource::collection($this->messages->attachments) ?? 
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'created_by' => new UserResource($this->whenLoaded('creator'))
        ];
    }
}
