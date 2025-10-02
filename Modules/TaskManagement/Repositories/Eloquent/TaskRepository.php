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
        $task = Task::with(['creator', 'editor', 'assignee', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags'])->whereUuid($uuid)->first();
        if(!$task){
           throw new ModelNotFoundException('Tâche non trouvée');
        }
        return $task;
    }

    public function findById(int $id): Task
    {
        $task = Task::with(['creator', 'editor', 'assignee', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags'])->whereId($id)->first();
        if(!$task){
           throw new ModelNotFoundException('Tâche non trouvée');
        }
        return $task;
    }

    public function getAll(Request $request): AnonymousResourceCollection
    {
        //récupérer les taches de l'utilisateur connecté et les tâches qui sont assignées à l'utilisateur connecté
        $user_id = Auth::id();
        $task = Task::where('parent_id', null)->OrderBy('created_at', 'desc')->Where('created_by', $user_id)->orWhere('assignee_id', $user_id)->get();
        return TaskListResource::collection($task);
    }

    public function assigneeTask(Task $task, array $data): Task
    {
        $task->assignee_id = $data['assignee_id'];
        $task->save();
        return $task;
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