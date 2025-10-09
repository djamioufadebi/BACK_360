<?php

namespace Modules\TaskManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\TaskManagement\Entities\Section;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\HRManagement\Entities\Department;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class TaskPlanning extends Model
{
    use HasFactory, HasUuid, TrackUser, SoftDeletes;

    protected $fillable = [
        'department_id', 'owner_id', 'name', 'description', 
        'start_date', 'due_date', 'status', 'color', 'is_private', 'is_active', 'is_completed', 'completed_at',
        'created_by', 'updated_by', 'created_at', 'updated_at'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'due_date' => 'datetime',
        'is_private' => 'boolean',
        'is_active' => 'boolean',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Le département auquel ce planning est rattaché.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Le propriétaire (manager) du planning.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Les sections (colonnes) de ce planning.
     */
    public function sections(): HasMany
    {
        return $this->hasMany(Section::class);
    }

    /**
     * Raccourci pour obtenir toutes les tâches de ce planning à travers les sections.
     */
    public function tasks(): HasManyThrough
    {
        return $this->hasManyThrough(Task::class, Section::class);
    }

    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
