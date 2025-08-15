<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AdministrativeManagement\Entities\Message;

class MessageAttachment extends Model
{

    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['uuid', 'message_id', 'file_path', 'file_name'];

    protected $casts = [
        'uuid' => 'string',
        'message_id' => 'integer',
        'file_path' => 'string',
        'file_name' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function message()
    {
        return $this->belongsTo(Message::class, 'message_id');
    }

}
