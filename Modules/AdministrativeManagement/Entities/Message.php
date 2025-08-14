<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['uuid', 'discussion_id', 'sender_id', 'content', 'sent_at'];

    protected $casts = [
        'uuid' => 'string',
        'discussion_id' => 'string',
        'sender_id' => 'integer',
        'sent_at' => 'datetime',
    ];

    public function discussion()
    {
        return $this->belongsTo(Discussion::class, 'discussion_id', 'uuid');
    }

    public function sender()
    {
        return $this->belongsTo(\App\Models\User::class, 'sender_id');
    }

    public function attachments()
    {
        return $this->hasMany(MessageAttachment::class, 'message_id');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
