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
        'created_by',
        'updated_by',
        'status'
    ];

    protected $casts = [
        'agenda_items' => 'array',
        'decisions' => 'array',
        'participants_list' => 'array',
        'satisfaction_rating' => 'integer',
        'feedback_summary' => 'string',
        'follow_up_actions' => 'array',
        'tags' => 'array',
        'document_path' => 'string',
        'attendance_sheet' => 'string',
        'created_by' => 'integer',
        'updated_by' => 'integer',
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

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
