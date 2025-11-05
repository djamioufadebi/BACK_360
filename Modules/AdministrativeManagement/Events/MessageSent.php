<?php

namespace Modules\AdministrativeManagement\Events;

use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PresenceChannel;
use Modules\AdministrativeManagement\Entities\Message;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Modules\AdministrativeManagement\Entities\Discussion;

class MessageSent implements ShouldBroadcastNow
{
    use SerializesModels;

    public function __construct(
        public Discussion $discussion,
        public Message $message
    ) {
        $this->message->loadMissing('sender');
    }

    public function broadcastOn(): array
    {
        return [new PresenceChannel('discussions.'.$this->discussion->uuid)];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => [
                'uuid'    => $this->message->uuid,
                'content' => $this->message->content,
                'sender'  => [
                    'id'         => $this->message->sender->id,
                    'first_name' => $this->message->sender->first_name,
                    'last_name'  => $this->message->sender->last_name,
                ],
                'sent_at' => optional($this->message->sent_at)?->toISOString(),
            ],
            'discussion' => [
                'uuid'  => $this->discussion->uuid,
                'title' => $this->discussion->title,
            ],
        ];
    }
}