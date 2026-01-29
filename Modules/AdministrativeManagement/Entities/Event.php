<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Modules\FileManagement\Entities\Document;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\AdministrativeManagement\Entities\EventReport;

class Event extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title',
        'description',
        'subject',
        'type',
        'status',
        'agenda_items',
        'document_path',
        'location',
        'external_participants',
        'host_id',
        'event_tags',
        'created_by',
        'updated_by',
        'status',
        'started_at',
        'is_started',
        'is_published',
        'is_active',
        'is_archived',
        'archived_by',
        'archived_at',
        'published_by',
        'published_at',
        'agenda',
        'observation',
        'cancelled_at',
        'is_cancelled',
        'decision_points',
        'trainer_id',
        'course_materials',
        'duration_hours',
        'speakers',
        'registration_link',
        'venue_details',
        'theme',
        'catering_provider',
        'custom_fields',
        'report_writer_id',
        'moderator_id',
        'event_periods',
        'decision_points',
        'external_moderator',
        'external_trainer',
        'external_participant',
        'event_schedule',
        'schedule_option',
        'feedback_link'
    ];

    protected $casts = [
        'event_tags'          => 'array',
        'event_schedule' => 'array',
        'agenda_items'        => 'array',
        'event_periods'       => 'array',
        'decision_points'     => 'array',
        'external_moderator'  => 'array',
        'external_trainer'    => 'array',
        'external_participants' => 'array',
        'course_materials'    => 'array',
        'speakers'            => 'array',
        'custom_fields'       => 'array',
        'started_at'          => 'datetime',
        'is_started'          => 'boolean',
        'is_published'        => 'boolean',
        'is_active'           => 'boolean',
        'is_archived'         => 'boolean',
        'is_cancelled'        => 'boolean',
        'start_time'          => 'datetime',
        'end_time'            => 'datetime',
        'published_at'        => 'datetime',
        'cancelled_at'        => 'datetime',
        'archived_at'         => 'datetime',
        'created_at'          => 'datetime',
        'updated_at'          => 'datetime',
    ];



    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function recipients(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'event_recipient', 'event_id', 'employee_id');
    }

    public function host()
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function reports()
    {
        return $this->hasMany(EventReport::class, 'event_id', 'id');
    }

    public function archivedBy()
    {
        return $this->belongsTo(User::class, 'archived_by');
    }


    public function moderator()
    {
        return $this->belongsTo(Employee::class, 'moderator_id');
    }

    public function trainer()
    {
        return $this->belongsTo(Employee::class, 'trainer_id');
    }

    public function reporter()
    {
        return $this->belongsTo(Employee::class, 'report_writer_id');
    }

    public function document(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
    }

    /**
     * Obtenir le nom de la colonne pour la résolution implicite du modèle de route.
     * C'est la méthode clé pour le Route Model Binding par UUID.
     *
     * @return string
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
