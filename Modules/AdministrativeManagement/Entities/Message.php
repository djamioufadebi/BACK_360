<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Entities\MessageAttachment;

class Message extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'uuid',
        'discussion_id',
        'sender_id',
        'content',
        'read',
         'read_at',
         'sent_at',
         'status',
         'created_by',
         'updated_by',
         'created_at',
         'updated_at'

    ];

    protected $casts = [
        'uuid' => 'string',
        'discussion_id' => 'string',
        'sender_id' => 'integer',
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
        'status' => 'string',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    public function discussion()
    {
        return $this->belongsTo(Discussion::class, 'discussion_id', 'uuid');
    }

    public function sender()
    {
        return $this->belongsTo(Employee::class, 'sender_id');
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
