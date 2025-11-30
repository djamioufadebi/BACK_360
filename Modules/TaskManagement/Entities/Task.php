<?php

namespace Modules\TaskManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Tag;
use Modules\TaskManagement\Entities\Comment;
use Modules\TaskManagement\Entities\Section;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\TaskManagement\Entities\TaskDependency;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\HRManagement\Entities\Employee;

class Task extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'created_by',
        'updated_by',
        'parent_id',
        'section_id',
        'name',
        'weight',
        'description',
        'status',
        'due_on',
        'due_date',
        'is_completed',
        'completed_at',
        'priority',
        'order', 
        'start_on', 
        'estimated_hours'
    ];

    protected $casts = [
        'due_on' => 'datetime',
        'due_date' => 'datetime',
        'completed_at' => 'datetime',
        'is_completed' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'start_on' => 'datetime',
    ];

    public function dependencies()
    {
        return $this->hasMany(TaskDependency::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

  
    // public function assignees(): BelongsToMany
    // {
    //     return $this->belongsToMany(User::class, 'task_user', 'task_id', 'user_id');
    // }

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'employee_task', 'task_id', 'employee_id');
    }
    
    /**
     * Get the parent task.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'parent_id');
    }

    /**
     * Get the sub-tasks for the task.
     */
    public function subtasks(): HasMany
    {
        return $this->hasMany(Task::class, 'parent_id');
    }

    /**
     * The tasks that this task blocks.
     */
    public function blockedTasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'blocking_task_id', 'blocked_task_id');
    }

    /**
     * The tasks that block this task.
     */
    public function blockingTasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'blocked_task_id', 'blocking_task_id');
    }
    
    /**
     * Get all of the task's comments.
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Get all of the tags for the task.
     */
    public function taskTags(): MorphToMany
    {
        return $this->morphToMany(TaskTag::class, 'taggable');
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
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
