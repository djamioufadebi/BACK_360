<?php

namespace Modules\TaskManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Entities\Section;
use Modules\TaskManagement\Emails\TaskAssignedNotification;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Eloquent\TaskRepository;

class TaskService 
{
    public function __construct(
        private TaskRepository $taskRepository
    ) {}
    public function getAllTask(Request $request, Section $section): AnonymousResourceCollection
    {
        return $this->taskRepository->getAll($request, $section);
    }

    public function createTask(array $data, Section $section): Task
    {
        return $this->taskRepository->create($data, $section);
    }

    public function updateTask(Task $task, array $data, Section $section): Task
    {
        return $this->taskRepository->update($task, $data, $section);
    }

    public function deleteTask(Task $task, Section $section): bool
    {
        return $this->taskRepository->delete($task, $section);
    }

    public function getTaskById( Section $section, int $id): Task
    {
        return $this->taskRepository->findById( $section, $id);
    }

    public function getTaskByUuid(string $uuid, Section $section): Task
    {
        return $this->taskRepository->findByUuid($section, $uuid);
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