<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AdministrativeManagement\Entities\Message;
use App\Models\User;

class MessageAttachment extends Model
{

    use HasFactory, HasUuid, TrackUser;

    protected $fillable = ['message_id', 'file_path', 'file_name', 'created_by', 'updated_by'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function message()
    {
        return $this->belongsTo(Message::class, 'message_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }



    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
