<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Transformers\TaskResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\TaskManagement\Transformers\TaskListResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Contracts\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface 
{
    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function delete(Task $task): bool
    {
        return $task->delete();
    }

    public function findByUuid(string $uuid): Task
    {
        $task = Task::with(['creator', 'editor', 'assignees', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags'])->whereUuid($uuid)->first();
        if(!$task){
           throw new ModelNotFoundException('Tâche non trouvée');
        }
        return $task;
    }

    public function findById(int $id): Task
    {
        $task = Task::with(['creator', 'editor', 'assignees', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags'])->whereId($id)->first();
        if(!$task){
           throw new ModelNotFoundException('Tâche non trouvée');
        }
        return $task;
    }

    public function getAll(Request $request): AnonymousResourceCollection
    {
        $user_id = Auth::id();

        $tasks = Task::query()
            ->whereNull('parent_id')
            ->where(function ($query) use ($user_id) {
                $query->where('created_by', $user_id)
                      ->orWhereHas('assignees', function ($subQuery) use ($user_id) {
                          $subQuery->where('users.id', $user_id);
                      });
            })->with(['assignees', 'creator'])->latest()->paginate($request->input('per_page', 15));
            
        return TaskListResource::collection($tasks);
    }

    public function assigneeTask(Task $task, array $data): Task
    {
        if (isset($data['assignee_id']) && !empty($data['assignee_id']) ) {
            $task->assignees()->sync($data['assignee_id']);
        }

        $task->update([
            'status' => 'assigned',
        ]);

        return $task->load('assignees');
    }

    public function completeTask(Task $task): Task
    {
        $completed = $task->is_completed;
        if(!$completed) {
            $task->update([
                'is_completed' => true,
                'completed_at' => now(),
            ]);
        }
        else {
            $task->update([
                'is_completed' => false,
                'completed_at' => null,
            ]);
        }
        return $task;
    }

    public function archiveTask(Task $task): Task
    {
        $archived = $task->is_archived;
        if(!$archived) {
            $task->update([
                'is_archived' => true,
                'archived_at' => now(),
            ]);
        }
        else {
            $task->update([
                'is_archived' => false,
                'archived_at' => null,
            ]);
        }
        return $task;
    }

}