<?php

namespace Modules\TaskManagement\Services;

use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Entities\Section;
use Modules\TaskManagement\Services\SectionService; 
use Modules\TaskManagement\Services\TaskPlanningService;
use Modules\TaskManagement\Emails\TaskAssignedNotification;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Eloquent\TaskRepository;

class TaskService 
{
    public function __construct(
        private TaskRepository $taskRepository, 
        private TaskPlanningService $taskPlanningService,
        private SectionService $sectionService,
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
                Mail::to($user->email)->send(new TaskAssignedNotification($task, $user));
            }
        }
    }

    // public function insertAll(array $data)
    // {
    //     return DB::transaction(function () use ($data) {
    //         // 1. Créer le planning
    //         $planning = $this->taskPlanningService->createPlanning($data['planning']);

    //         // 2. Créer les sections et leurs tâches
    //         foreach ($data['sections'] as $sectionData) {
    //             $section = $this->sectionService->createSection($planning, $sectionData);

    //             // Si la section contient des tâches
    //             if (isset($sectionData['tasks']) && is_array($sectionData['tasks'])) {
    //                  // Récupérer les IDs des assignés (qui sont des IDs d'utilisateurs ici)
    //                  $assigneeUserIds = $sectionData['assignee_ids'] ?? [];
    //                 foreach ($sectionData['tasks'] as $taskData) {
    //                     $task = $this->createTask($taskData, $section);
    //                     if (!empty($assigneeUserIds)) {
    //                         //au lieu de assignee_ids, on met assignee_id pour chaque : le assigneeTask attend de assignee_id dans le repository
    //                         $this->assigneeTask($task, $assigneeUserIds);
    //                     }
    //                 }
    //             }

    //         }

    //         return $planning->fresh(['sections.tasks.assignees', 'creator', 'editor', 'sections.tasks.assignees.parent', 'sections.tasks.parent', 'sections.tasks.subtasks', 'sections.tasks.blockingTasks', 'sections.tasks.blockedTasks', 'sections.tasks.comments', 'sections.tasks.taskTags']);

    //     });
    // }

    public function insertAll(array $data)
    {
        return DB::transaction(function () use ($data) {
            // 1. Créer le planning
            $planning = $this->taskPlanningService->createPlanning($data['planning']);

            // 2. Créer les sections et leurs tâches
            foreach ($data['sections'] as $sectionData) {
                $section = $this->sectionService->createSection($planning, $sectionData);

                // Si la section contient des tâches
                if (isset($sectionData['tasks']) && is_array($sectionData['tasks'])) {
                    foreach ($sectionData['tasks'] as $taskData) {
 
                        $taskDataForCreation = Arr::except($taskData, ['assignee_ids']);

                        $task = $this->createTask($taskDataForCreation, $section); 

                        $assigneeUserIds = $taskData['assignee_ids'] ?? [];
                        
                        if (!empty($assigneeUserIds)) {
                            
                            $assigneeDataForTask = ['assignee_id' => $assigneeUserIds];
                            
                            $this->assigneeTask($task, $assigneeDataForTask);
                        }
                    }
                }
            }
            return $planning->fresh([
                'sections.tasks.assignees', 
                'creator', 
                'editor', 
                'sections.tasks.parent', 
                'sections.tasks.subtasks', 
                'sections.tasks.blockingTasks', 
                'sections.tasks.blockedTasks', 
                'sections.tasks.comments', 
                'sections.tasks.taskTags'
            ]);
        });
    }


    public function myTasks(Request $request)
    {
        return $this->taskRepository->myTasks($request);
    }

    public function getTasksStats($filters)
    {
        return $this->taskRepository->getTasksStatisticsAndLatest($filters);
    }

}