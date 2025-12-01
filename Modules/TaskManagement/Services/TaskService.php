<?php

namespace Modules\TaskManagement\Services;

use Exception;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Entities\Section;
use Modules\TaskManagement\Entities\TaskPlanning;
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

    public function getAllTasksForGeneralPlanning(Request $request): AnonymousResourceCollection
    {
        return $this->taskRepository->getAllTasksForGeneralPlanning($request);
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

    public function getTaskById(Section $section, int $id): Task
    {
        return $this->taskRepository->findById($section, $id);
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
        foreach ($task->assignees as $employee) {
            // Vérification sécurisée : l'employé a-t-il un utilisateur actif ?
            if ($employee->user?->email) {
                try {
                    Mail::to($employee->user->email)
                        ->send(new TaskAssignedNotification($task, $employee));
                } catch (Exception $e) {
                    Log::warning('Échec envoi mail tâche assignée', [
                        'task_id' => $task->id,
                        'employee_id' => $employee->id,
                        'email' => $employee->user->email,
                        'error' => $e->getMessage()
                    ]);
                }
            } else {
                Log::info('Pas d\'email pour notification de tâche', [
                    'task_id' => $task->id,
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->full_name ?? 'Inconnu',
                    'has_user' => !is_null($employee->user),
                    'user_email' => $employee->user?->email
                ]);
            }
        }
    }

    // public function sendAssignmentNotifications(Task $task): void
    // {
    //     foreach ($task->assignees as $employee) {
    //         if ($employee->user->email) {
    //             Mail::to($employee->user->email)->send(new TaskAssignedNotification($task, $employee));
    //         }
    //     }
    // }


    public function insertAll(array $data)
    {
        return DB::transaction(function () use ($data) {
            // ✅ 1. Calcul du poids total de toutes les tâches du planning
            $totalWeight = 0;
            foreach ($data['sections'] as $sectionData) {
                if (isset($sectionData['tasks']) && is_array($sectionData['tasks'])) {
                    foreach ($sectionData['tasks'] as $taskData) {
                        // Récupération du poids ou 0 si manquant
                        $weight = $taskData['weight'] ?? 0;
                        // Nettoyage (en cas de %, string ou virgule)
                        $weight = (float) str_replace(['%', ','], ['', '.'], $weight);
                        $totalWeight += $weight;
                    }
                }
            }

            // ✅ 3. Création du planning
            $planning = $this->taskPlanningService->createPlanning($data['planning']);

            // ✅ 4. Création des sections et tâches
            foreach ($data['sections'] as $sectionData) {
                $section = $this->sectionService->createSection($planning, $sectionData);

                if (isset($sectionData['tasks']) && is_array($sectionData['tasks'])) {
                    foreach ($sectionData['tasks'] as $taskData) {
                        $taskDataForCreation = Arr::except($taskData, ['assignee_ids']);
                        $task = $this->createTask($taskDataForCreation, $section);

                        $assigneeUserIds = $taskData['assignee_ids'] ?? [];
                        if (!empty($assigneeUserIds)) {
                            $this->assigneeTask($task, ['assignee_id' => $assigneeUserIds]);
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

    public function updateAll(array $data, TaskPlanning $planning)
    {
        return DB::transaction(function () use ($data, $planning) {

            // ✅ 1. Calcul du poids total de toutes les tâches du planning
            $totalWeight = 0;
            foreach ($data['sections'] as $sectionData) {
                if (isset($sectionData['tasks']) && is_array($sectionData['tasks'])) {
                    foreach ($sectionData['tasks'] as $taskData) {
                        // Récupération du poids ou 0 si manquant
                        $weight = $taskData['weight'] ?? 0;
                        // Nettoyage (en cas de %, string ou virgule)
                        $weight = (float) str_replace(['%', ','], ['', '.'], $weight);
                        $totalWeight += $weight;
                    }
                }
            }

            // ✅ 3. Mise à jour du planning
            $planning = $this->taskPlanningService->updatePlanning($planning, $data['planning']);

            // ✅ 4. Mise à jour des sections et tâches
            foreach ($data['sections'] as $sectionData) {
                $section = $this->sectionService->updateSection($planning, $sectionData['id'], $sectionData);

                if (isset($sectionData['tasks']) && is_array($sectionData['tasks'])) {
                    foreach ($sectionData['tasks'] as $taskData) {
                        $taskDataForUpdate = Arr::except($taskData, ['assignee_ids']);
                        $task = $this->updateTask($sectionData['id'], $taskDataForUpdate, $section);

                        $assigneeUserIds = $taskData['assignee_ids'] ?? [];
                        if (!empty($assigneeUserIds)) {
                            $this->assigneeTask($task, ['assignee_id' => $assigneeUserIds]);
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

    //myTasksAssignedByPlannings
    public function myTasksAssignedByPlannings(Request $request)
    {
        return $this->taskRepository->myTasksAssignedByPlannings($request);
    }

    public function myDepartmentPlannings(Request $request)
    {
        return $this->taskRepository->myDepartmentPlannings($request);
    }

    public function getTasksStats($filters)
    {
        return $this->taskRepository->getTasksStatisticsAndLatest($filters);
    }
}
