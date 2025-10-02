<?php

namespace Modules\TaskManagement\Services;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Eloquent\TaskRepository;

class TaskService 
{
    public function __construct(
        private TaskRepository $taskRepository
    ) {}
    public function getAllTask(Request $request): AnonymousResourceCollection
    {
        return $this->taskRepository->getAll($request);
    }

    public function createTask(array $data): Task
    {
        return $this->taskRepository->create($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        return $this->taskRepository->update($task, $data);
    }

    public function deleteTask(Task $task): bool
    {
        return $this->taskRepository->delete($task);
    }

    public function getTaskById(int $id): Task
    {
        return $this->taskRepository->findById($id);
    }

    public function getTaskByUuid(string $uuid): Task
    {
        return $this->taskRepository->findByUuid($uuid);
    }

    public function assigneeTask(Task $task, array $data): Task
    {
        return $this->taskRepository->assigneeTask($task, $data);
    }

    public function completeTask(Task $task): Task
    {
        return $this->taskRepository->completeTask($task);
    }

    public function archiveTask(Task $task): Task
    {
        return $this->taskRepository->archiveTask($task);
    }
}