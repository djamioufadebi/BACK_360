<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\AdministrativeManagement\Entities\EventReport;
use Modules\AdministrativeManagement\Entities\EventRecipient;

class Event extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title',
        'description',
        'type',
        'status',
        'location',
        'start_time',
        'end_time',
        'duration_minutes',
        'participants_limit',
        'host_id',
        'event_tags',
        'created_by',
        'updated_by',
        'status',
        'is_started',
        'is_published',
        'is_active',
        'is_archived',
        'archived_by',
        'archived_at',
        'published_by',
        'published_at'
    ];

    protected $casts = [
        'event_tags' => 'array',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'archived_at' => 'datetime',
        'is_started' => 'boolean',
        'is_published' => 'boolean',
        'is_active' => 'boolean',
        'is_archived' => 'boolean',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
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
        return $this->belongsToMany(Employee::class, 'event_recipients', 'event_id', 'employee_id');
    }

    public function host()
    {
        return $this->belongsTo(Employee::class, 'host_id');
    }

    public function reports()
    {
        return $this->hasMany(EventReport::class, 'event_id', 'id');
    }

    public function archivedBy()
    {
        return $this->belongsTo(Employee::class, 'archived_by');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
