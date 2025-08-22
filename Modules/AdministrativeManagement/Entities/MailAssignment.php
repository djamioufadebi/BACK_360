<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AdministrativeManagement\Entities\MailItem;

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
}
