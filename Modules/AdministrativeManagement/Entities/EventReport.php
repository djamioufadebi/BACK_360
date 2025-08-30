<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\AdministrativeManagement\Entities\Event;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventReport extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'event_id',
        'summary',
        'agenda_items',
        'decisions',
        'participants_list',
        'satisfaction_rating',
        'feedback_summary',
        'follow_up_actions',
        'tags',
        'document_path',
        'attendance_sheet',
        'validated',
        'validated_at',
        'validated_by',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'agenda_items' => 'array',
        'decisions' => 'array',
        'participants_list' => 'array',
        'validated_at' => 'datetime',
        'feedback_summary' => 'string',
        'follow_up_actions' => 'array',
        'tags' => 'array',
        'validated' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
