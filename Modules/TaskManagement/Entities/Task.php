<?php

namespace Modules\TaskManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\ProductManagement\Entities\Tag;
use Modules\TaskManagement\Entities\Comment;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\TaskManagement\Entities\TaskDependency;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Task extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'uuid',
        'created_by',
        'updated_by',
        'assignee_id',
        'parent_id',
        'name',
        'description',
        'due_on',
        'is_completed',
        'completed_at',
        'priority',
        'order'
    ];

    protected $casts = [
        'due_on' => 'datetime',
        'completed_at' => 'datetime',
        'is_completed' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function dependencies()
    {
        return $this->hasMany(TaskDependency::class);
    }

    /**
     * Get the user that is assigned to the task.
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }
    
    /**
     * Get the parent task.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Task::class, 'parent_id');
    }

     /**
     * Pour charger toute la hiérarchie récursive
     *
     * @return HasMany
     */
    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive');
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
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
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
