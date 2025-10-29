<?php

namespace Modules\TaskManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Entities\TaskPlanning;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Section extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'name',
        'description',
        'status',
        'is_active',
        'task_planning_id',
        'order',
        'is_completed',
        'completed_at',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];



    protected $casts = [
        'is_active' => 'boolean',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];


    /**
     * Le planning auquel cette section appartient.
     */
    public function planning(): BelongsTo
    {
        return $this->belongsTo(TaskPlanning::class, 'task_planning_id');
    }


    public function tasks()
    {
        return $this->hasMany(Task::class);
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
