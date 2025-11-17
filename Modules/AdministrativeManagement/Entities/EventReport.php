<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\FileManagement\Entities\Document;
use Modules\AdministrativeManagement\Entities\Event;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventReport extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'event_id',
        'follow_up_actions',
        'attendance_sheet',
        'discussion_points',
        'actual_schedule',

        'summary',
        'agenda_items',
        'decisions',
        'participants_list',
        'satisfaction_rating',
        'feedback_summary',
        'tags',
        'document_path',
        'validated',
        'validated_at',
        'validated_by',
        'status',
        'created_by',
        'updated_by',
        'minutes_details',
        'action_items_status',
        'attendance_percentage',
        'trainer_feedback',
        'certification_results',
        'training_evaluation',
        'attendance_record',
        'speaker_feedback',
        'attendance_statistics',
        'sponsor_feedback',
        'participant_feedback',
        'live_stream_metrics',
        'guest_feedback',
        'catering_review',
        'entertainment_rating',
        'custom_report_data',
        'additional_observations',

        'objective',
        'results',
        'recommandations',
        'proceedings',
        'difficulties',
        'evaluation'
    ];

    protected $casts = [
        'agenda_items' => 'array',
        'decisions' => 'array',
        'participants_list' => 'array',
        'validated_at' => 'datetime',
        'follow_up_actions' => 'array',
        'attendance_sheet' => 'array',
        'discussion_points' => 'array',
        'actual_schedule' => 'array',
        'feedback_summary' => 'string',
        'tags' => 'array',
        'validated' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'action_items_status' => 'array',
        'certification_results' => 'array',
        'training_evaluation' => 'array',
        'attendance_record' => 'array',
        'speaker_feedback' => 'array',
        'attendance_statistics' => 'array',
        'sponsor_feedback' => 'array',
        'live_stream_metrics' => 'array',
        'custom_report_data' => 'array',
        'additional_observations' => 'array'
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

    public function document(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
