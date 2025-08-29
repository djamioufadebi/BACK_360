<?php

namespace Modules\MailManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MailAssignment extends Model
{
    use HasFactory, HasUuid, TrackUser;


    protected $fillable = ['uuid', 'mail_id', 'assigned_to', 'status', 'deadline'];

    protected $casts = [
        'uuid' => 'string',
        'mail_id' => 'integer',
        'assigned_to' => 'integer',
        'deadline' => 'datetime',
        'status' => 'string',
    ];

    public function mail(): BelongsTo
    {
        return $this->belongsTo(MailItem::class, 'mail_id');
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
