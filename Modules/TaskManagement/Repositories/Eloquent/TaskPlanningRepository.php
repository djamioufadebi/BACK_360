<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use App\Exceptions\BusinessRuleException;
use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\TaskManagement\Entities\Task;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\TaskManagement\Entities\TaskPlanning;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\TaskManagement\Transformers\TaskPlanningResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Transformers\TaskPlanningListResource;
use Modules\TaskManagement\Repositories\Contracts\TaskPlanningInterface;

class TaskPlanningRepository implements TaskPlanningInterface
{
    use DynamicQueryTrait;

    // Dans TaskPlanningRepository.php

    private function getCurrentUserDepartmentTreeIds(): array
    {
        $user = Auth::user();
        $employee = $user->target;
        if (!$employee?->department_id) {
            return [];
        }
        return $this->getDepartmentTreeIds($employee->department_id);
    }

    private function getDepartmentTreeIds(int $departmentId): array
    {
        $ids = [$departmentId];
        $children = Department::where('parent_id', $departmentId)->pluck('id')->toArray();
        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getDepartmentTreeIds($childId));
        }
        return array_unique($ids);
    }

    public function getAllPlannings(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $loggedInUserId = $user->id;

        //tous les plannings et leurs sections et leurs tâches
        $query = TaskPlanning::with([
            'sections',
            //uniquement les tâches assignées au user connecté et uniquement les taches parentes parent_id = null
            'sections.tasks' => function ($query) use ($user) {
                $query->whereNull('parent_id');
            },
            'sections.tasks.assignees',
            'sections.tasks.comments'
        ]);

        return TaskPlanningResource::collection($query->get());
    }


    public function getemployeeIdsofDepartmentTreeIds($departmentId)
    {
        $ids = [$departmentId];
        $children = Employee::whereIn('department_id', $departmentId)->pluck('id')->toArray();
        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getDepartmentTreeIds($childId));
        }
        return array_unique($ids);
    }

    public function all(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $employee = $user->target()->withTrashed()->first();
        $employeeId = $employee?->id;
        $departmentId = $employee?->department_id;
        $departementFilsIds = $this->getDepartmentTreeIds($departmentId);
        //recuperer tous les user_id des employés de ces departementsFilsIds
        $employeeIds = Employee::whereIn('department_id', $departementFilsIds)->pluck('id')->toArray();
        //les user_ids de ces employees
        $userIds = User::whereIn('target_id', $employeeIds)->pluck('id')->toArray();

        $plannings = TaskPlanning::query()->with(['owner', 'creator', 'editor', 'department']);
        //Voir tout les plannings que j'ai créé
        $plannings->where('created_by', $user->id);

        // Utilisateur avec permission "voir tout l'entité" → voit tout l'arbre départemental
        $canViewEntityPlannings = $user->hasPermissionTo('view_entity_plannings');
        if ($canViewEntityPlannings) {
            $plannings2 = TaskPlanning::query()->with(['owner', 'creator', 'editor', 'department']);
            $plannings2->whereIn('created_by', $userIds);

            $searchableColumns = ['name'];
            $plannings2 = $this->applyDynamicSearch($plannings2, $request, $searchableColumns);
            $plannings2 = $this->applyDynamicPagination($plannings2, $request);
            return TaskPlanningListResource::collection($plannings2);
        } 
    
        $searchableColumns = ['name'];
        $plannings = $this->applyDynamicSearch($plannings, $request, $searchableColumns);
        $plannings = $this->applyDynamicPagination($plannings, $request);

        return TaskPlanningListResource::collection($plannings);
    }

    public function findByUuid(string $uuid): ?TaskPlanning
    {
        $planning = TaskPlanning::where('uuid', $uuid)->first();

        if (!$planning) {
            throw new ModelNotFoundException('Planning non trouvé');
        }

        $user = Auth::user();
        $employee = $user->target()->withTrashed()->first();

        $employeeId = $employee?->id;
        $userId = $user->id;

        // Si l'utilisateur a la permission view_entity_plannings, on applique le filtre
        if ($user->hasPermissionTo('view_entity_plannings') && $employee?->department_id) {
            $allowedIds = $this->getCurrentUserDepartmentTreeIds();

            $planning->load([
                'owner',
                'creator',
                'editor',
                'department',
                'sections.tasks' => fn($q) => $q
                    ->whereHas('assignees', fn($sub) => $sub->whereIn('employees.department_id', $allowedIds))
                    ->with(['assignees.user', 'parent', 'subtasks', 'comments', 'blockingTasks', 'blockedTasks', 'taskTags'])
                    ->orderBy('due_on', 'desc'),
                'sections' => fn($q) => $q->withCount('tasks')
            ]);
        } else {
            // Sinon, garde le comportement actuel (tâches assignées ou créées)
            $planning->load([
                'sections.tasks' => function ($q) use ($userId, $employeeId) {
                    $q->where(function ($tq) use ($userId, $employeeId) {
                        $tq->where('created_by', $userId)
                            ->orWhereHas('assignees', function ($sub) use ($employeeId) {
                                $sub->where('employee_id', $employeeId);
                            });
                    })
                        ->with([
                            'assignees.user',
                            'parent',
                            'subtasks',
                            'comments',
                            'blockingTasks',
                            'blockedTasks',
                            'taskTags',
                        ])
                        ->orderBy('due_on', 'desc');
                },
                'sections' => fn($q) => $q->withCount('tasks'),
            ]);
        }

        return $planning;
    }

    public function findById(int $id): ?TaskPlanning
    {
        $planning = TaskPlanning::where('id', $id)->first();
        if (!$planning) {
            throw new ModelNotFoundException('Planning non trouvé');
        }
        $user = Auth::user();
        $employee = $user->target()->withTrashed()->first();
        $employeeId = $employee?->id;
        $userId = $user->id;

        // Si l'utilisateur a la permission view_entity_plannings → applique le filtre
        if ($user->hasPermissionTo('view_entity_plannings') && $employee?->department_id) {
            $allowedIds = $this->getCurrentUserDepartmentTreeIds();

            $planning->load([
                'owner',
                'creator',
                'editor',
                'department',
                'sections.tasks' => fn($q) => $q
                    ->whereHas('assignees', fn($sub) => $sub->whereIn('employees.department_id', $allowedIds))
                    ->with(['assignees.user', 'parent', 'subtasks', 'comments', 'blockingTasks', 'blockedTasks', 'taskTags'])
                    ->orderBy('due_on', 'desc'),
                'sections' => fn($q) => $q->withCount('tasks')
            ]);
        } else {
            // Sinon, garde le comportement actuel (tâches assignées ou créées)
            $planning->load([
                'sections.tasks' => fn($q) => $q
                    ->whereHas('assignees', fn($sub) => $sub->whereIn('employee_id', $employeeId))
                    ->with([
                        'assignees.user',
                        'parent',
                        'subtasks',
                        'comments',
                        'blockingTasks',
                        'blockedTasks',
                        'taskTags',
                    ])
                    ->orderBy('due_on', 'desc'),
                'sections' => fn($q) => $q->withCount('tasks'),
            ]);
        }

        return $planning;
    }

    public function getDepartmentById(int $id): ?Department
    {
        $department = Department::where('id', $id)->first();
        if (!$department) {
            throw new ModelNotFoundException('Departement non trouvé');
        }
        return $department;
    }

    public function getEmployeeById(int $id): ?Employee
    {
        $employee = Employee::where('id', $id)->first();
        if (!$employee) {
            throw new ModelNotFoundException('Employé non trouvé');
        }
        return $employee;
    }

    public function create(array $data): TaskPlanning
    {
        $planning = TaskPlanning::create($data);

        return $planning;
    }

    public function update(TaskPlanning $planning, array $data): TaskPlanning
    {
        $planning->update($data);
        return $planning;
    }

    public function delete(TaskPlanning $planning): bool
    {
        return DB::transaction(function () use ($planning) {
            // Charger les relations nécessaires en une seule requête optimisée
            $planning->load([
                'sections.tasks'
            ]);

            // Vérification ultra-rapide : y a-t-il au moins une tâche terminée 
            $hasCompletedTask = $planning->sections
                ->pluck('tasks')
                ->flatten()
                ->contains('is_completed', true);

            if ($hasCompletedTask) {
                throw new BusinessRuleException(
                    'Impossible de supprimer un planning contenant au moins une tâche terminée.',
                    422
                );
            }

            // Suppression propre et récursive (avec nettoyage complet des pivots)
            foreach ($planning->sections as $section) {
                foreach ($section->tasks as $task) {
                    $this->deleteTaskRecursively($task);
                }
            }

            // Suppression des sections + planning
            $planning->sections()->delete();
            $planning->delete();

            return true;
        });
    }

    // public function delete(TaskPlanning $planning): bool
    // {
    //     return DB::transaction(function () use ($planning) {

    //         $planning->load([
    //             'sections.tasks' => function ($q) {
    //                 $q->with(['subtasks', 'comments', 'assignees', 'blockingTasks', 'blockedTasks', 'taskTags']);
    //             },
    //         ]);

    //         $hasCompletedTask = false;
    //         foreach ($planning->sections as $section) {
    //             foreach ($section->tasks as $task) {
    //                 if ($task->is_completed == true) {
    //                     $hasCompletedTask = true;
    //                     break;
    //                 }
    //             }
    //             if ($hasCompletedTask) {
    //                 break;
    //             }
    //         }

    //         if ($hasCompletedTask) {
    //             throw new BusinessRuleException('Impossible de supprimer un planning contenant des tâches terminées');
    //         }

    //         foreach ($planning->sections as $section) {
    //             foreach ($section->tasks as $task) {
    //                 $task->delete();
    //             }
    //         }
    //         $planning->sections()->delete();
    //         $planning->delete();
    //         return true;
    //     });
    // }

    /**
     * Supprime une tâche et tout son sous-arbre, en nettoyant pivots et enfants d'abord.
     */
    private function deleteTaskRecursively(Task $task): void
    {
        $task->loadMissing(['subtasks', 'comments', 'assignees', 'blockingTasks', 'blockedTasks', 'taskTags']);

        foreach ($task->subtasks as $child) {
            $this->deleteTaskRecursively($child);
        }
        $task->assignees()->detach();
        $task->blockingTasks()->detach();
        $task->blockedTasks()->detach();
        $task->taskTags()->detach();

        $task->comments()->delete();
        $task->delete();
    }
}
