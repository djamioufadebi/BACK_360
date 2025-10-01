<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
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
        $task = Task::whereUuid($uuid)->first();
        if(!$task){
           throw new ModelNotFoundException('Tâche non trouvée');
        }
        return $task;
    }

    public function findById(int $id): Task
    {
        $task = Task::whereId($id)->first();
        if(!$task){
           throw new ModelNotFoundException('Tâche non trouvée');
        }
        return $task;
    }

    public function getAll(Request $request): AnonymousResourceCollection
    {
        $task = Task::OrderBy('created_at', 'desc');

        return TaskListResource::collection($task);
    }
}