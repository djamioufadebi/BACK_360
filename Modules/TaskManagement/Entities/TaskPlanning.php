<?php

namespace Modules\TaskManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\TaskManagement\Entities\Section;
use Modules\HRManagement\Entities\Department;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class TaskPlanning extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'department_id',
        'owner_id',
        'name',
        'description',
        'start_date',
        'due_date',
        'status',
        'color',
        'is_private',
        'is_active',
        'is_completed',
        'completed_at',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $appends = ['execution_rate'];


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




    // public function scopeVisibleInDepartmentTree(Builder $query, array $departmentIds): Builder
    // {
    //     return $query->where(function ($q) use ($departmentIds) {
    //         $q->whereIn('department_id', $departmentIds)
    //             ->orWhereHas('sections.tasks.assignees', function ($sub) use ($departmentIds) {
    //                 $sub->whereIn('department_id', $departmentIds);
    //             });
    //     });
    // }

    // public function scopeWithVisibleTasksInDepartmentTree(Builder $query, array $departmentIds): Builder
    // {
    //     return $query->with([
    //         'sections.tasks' => function ($taskQuery) use ($departmentIds) {
    //             $taskQuery->whereHas('assignees', function ($sub) use ($departmentIds) {
    //                 $sub->whereIn('department_id', $departmentIds);
    //             })
    //                 ->with([
    //                     'assignees.user',
    //                     'parent',
    //                     'subtasks',
    //                     'comments',
    //                     'blockingTasks',
    //                     'blockedTasks',
    //                     'taskTags'
    //                 ])
    //                 ->orderBy('due_on', 'desc');
    //         },
    //         'sections' => fn($q) => $q->withCount('tasks')
    //     ]);
    // }


    /**
     * Taux d'exécution (%) calculé dynamiquement.
     * - Pondéré par "weight" si au moins une tâche a un poids > 0
     * - Sinon, fallback au ratio (nb tâches complétées / nb tâches)
     */
    public function getExecutionRateAttribute(): float
    {
        $tasksQuery = $this->tasks();

        $weightedTotal = (float) $tasksQuery
            ->whereNotNull('tasks.weight')
            ->sum('tasks.weight');

        if ($weightedTotal > 0) {
            $weightedDone = (float) $tasksQuery
                ->whereNotNull('tasks.weight')
                ->where('tasks.is_completed', true)
                ->sum('tasks.weight');

            return round(min(100, ($weightedDone / $weightedTotal) * 100), 2);
        }

        $totalTasks = (int) $tasksQuery->count();
        if ($totalTasks === 0) {
            return 0.0;
        }

        $doneTasks = (int) $tasksQuery
            ->where('tasks.is_completed', true)
            ->count();

        return round(($doneTasks / $totalTasks) * 100, 2);
    }
}
