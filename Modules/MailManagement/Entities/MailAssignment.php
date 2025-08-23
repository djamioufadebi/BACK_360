<?php

namespace Modules\MailManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
