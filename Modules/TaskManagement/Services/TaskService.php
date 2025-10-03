<?php

namespace Modules\TaskManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Eloquent\TaskRepository;
use Modules\TaskManagement\Emails\TaskAssignedNotification;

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
        return DB::transaction(function () use ($task, $data) {
            $updatedTask = $this->taskRepository->assigneeTask($task, $data);
            $this->sendAssignmentNotifications($updatedTask);
            return $updatedTask;
        });
    }

    public function completeTask(Task $task): Task
    {
        return $this->taskRepository->completeTask($task);
    }

    public function archiveTask(Task $task): Task
    {
        return $this->taskRepository->archiveTask($task);
    }

    public function sendAssignmentNotifications(Task $task): void
    {
        foreach ($task->assignees as $user) {
            if ($user->email) {
                Mail::to($user->email)->queue(new TaskAssignedNotification($task, $user));
            }
        }
    }
}