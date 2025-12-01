<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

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

        $children = Department::where('parent_id', $departmentId)
            ->pluck('id')
            ->toArray();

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

    public function all(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $employee = $user->target()->withTrashed()->first();
        $employeeId = $employee?->id;

        $query = TaskPlanning::query()->where('is_completed', false);

        // Utilisateur avec permission "voir tout l'entité" → voit tout l'arbre départemental
        $canViewEntityPlannings = $user->hasPermissionTo('view_entity_plannings');
        $departmentTreeIds = $canViewEntityPlannings && $employee?->department_id
            ? $this->getCurrentUserDepartmentTreeIds()
            : [];

        if (!empty($departmentTreeIds)) {
            $query->visibleInDepartmentTree($departmentTreeIds);
        }

        // Chargement conditionnel des tâches visibles
        if (!empty($departmentTreeIds)) {
            $query->withVisibleTasksInDepartmentTree($departmentTreeIds);
        } else {
            $query->with([
                'sections.tasks' => function ($q) use ($user, $employeeId) {
                    $q->where(function ($tq) use ($user, $employeeId) {
                        $tq->where('created_by', $user->id)
                            ->orWhereHas('assignees', fn($aq) => $aq->where('employee_id', $employeeId));
                    })
                        ->with(['assignees.user', 'parent', 'subtasks', 'comments'])
                        ->orderBy('due_on', 'desc');
                },
                'sections' => fn($q) => $q->withCount('tasks')
            ]);
        }

        // Relations
        $query->with(['owner', 'creator', 'editor', 'department']);

        // Recherche + pagination
        $searchableColumns = ['name', 'description'];
        $query = $this->applyDynamicSearch($query, $request, $searchableColumns);
        $query = $this->applyDynamicPagination($query, $request);

        return TaskPlanningListResource::collection($query);
    }

    // public function all(Request $request): AnonymousResourceCollection
    // {
    //     $user = Auth::user();
    //     $employee = $user->target()->withTrashed()->first();
    //     $employeeId = $employee?->id;

    //     $query = TaskPlanning::query()->where('is_completed', false);
    //     // Responsable de département avec permission spéciale → voit tout son arbre
    //     if ($user->hasPermissionTo('view_entity_plannings') && $employee?->department_id) {
    //         $allowedIds = $this->getCurrentUserDepartmentTreeIds();
    //         $query->visibleInDepartmentTree($allowedIds);
    //     }
    //     // Responsable de département classique
    //     // if ($employee?->is_responsible && $employee?->department_id) {
    //     //     $deptId = $employee->department_id;
    //     //     $query->where(function ($q) use ($deptId, $user, $employeeId) {
    //     //         $q->where('department_id', $deptId)
    //     //             ->orWhere('created_by', $user->id)
    //     //             ->orWhereHas('sections.tasks.assignees', fn($sq) => $sq->where('employee_id', $employeeId));
    //     //     });
    //     // }
    //     // // Utilisateur normal → seulement ses plannings ou ceux avec tâches assignées
    //     // else {
    //     //     $query->where(function ($q) use ($user, $employeeId) {
    //     //         $q->where('created_by', $user->id)
    //     //             ->orWhereHas('sections.tasks.assignees', fn($sq) => $sq->where('employee_id', $employeeId));
    //     //     });
    //     // }

    //     // Chargement des tâches selon le contexte
    //     if ($user->hasPermissionTo('view_entity_plannings') && !empty($this->getCurrentUserDepartmentTreeIds())) {
    //         $allowedIds = $this->getCurrentUserDepartmentTreeIds();
    //         $query->withVisibleTasksInDepartmentTree($allowedIds);
    //     } else {
    //         $query->with([
    //             'sections.tasks' => function ($q) use ($user, $employeeId) {
    //                 $q->where(function ($tq) use ($user, $employeeId) {
    //                     $tq->where('created_by', $user->id)
    //                         ->orWhereHas('assignees', function ($aq) use ($employeeId) {
    //                             $aq->where('employee_id', $employeeId);
    //                         });
    //                 })
    //                     ->with(['assignees.user', 'parent', 'subtasks', 'comments'])
    //                     ->orderBy('due_on', 'desc');
    //             }
    //         ]);
    //     }

    //     $query->with(['owner', 'creator', 'editor', 'department', 'sections' => fn($q) => $q->withCount('tasks')]);

    //     $searchableColumns = ['name', 'description'];
    //     $query = $this->applyDynamicSearch($query, $request, $searchableColumns);
    //     $query = $this->applyDynamicPagination($query, $request);

    //     return TaskPlanningListResource::collection($query);
    // }

    // public function all(Request $request): AnonymousResourceCollection
    // {
    //     $user = Auth::user();
    //     $loggedInUserId = $user->id;

    //     $employee = $user->target;
    //     $employeeId = $employee?->id;
    //     //uniquement les plannings qui ne sont pas encore terminé // ou execution_rate < 100
    //     $query = TaskPlanning::query()->where('is_completed', false);

    //     // 1- Les responsables (admin, president, interim-president) voient TOUS les plannings
    //     if ($user->hasRole('admin') || $user->hasRole('president') || $user->hasRole('interim-president')) {
    //         // Pas de filtre sur la requête principale TaskPlanning
    //         // Ils verront tous les TaskPlannings
    //     }
    //     // 2- Le responsable d'un département verra tous les plannings de son département
    //     else if ($user->target->is_responsible) {
    //         $departmentId = $user->target->department_id;

    //         if ($departmentId) {
    //             // Le responsable de département voit les plannings de son département
    //             // OU les plannings qu'il a créés
    //             // OU les plannings qui contiennent des tâches qui lui sont assignées
    //             $query->where(function ($q) use ($departmentId, $loggedInUserId, $employeeId) {
    //                 $q->where('department_id', $departmentId)
    //                     ->orWhere('created_by', $loggedInUserId)
    //                     ->orWhereHas('sections.tasks.assignees', function ($subQuery) use ( $employeeId) {
    //                         $subQuery->where('employee_id', $employeeId);
    //                     });
    //             });
    //         } else {
    //             // Fallback si pas de département : voit les siens ou ceux avec des tâches assignées
    //             $query->where(function ($q) use ($loggedInUserId, $employeeId) {
    //                 $q->where('created_by', $loggedInUserId)
    //                     ->orWhereHas('sections.tasks.assignees', function ($subQuery) use ( $employeeId) {
    //                         $subQuery->where('employee_id', $employeeId);
    //                     });
    //             });
    //         }
    //     }
    //     // 3- Les utilisateurs simples verront les plannings qu'ils ont créés OU
    //     // les plannings qui contiennent des tâches qui leur sont assignées.
    //     else {
    //         $query->where(function ($q) use ($loggedInUserId, $employeeId) {
    //             $q->where('created_by', $loggedInUserId)
    //                 ->orWhereHas('sections.tasks.assignees', function ($subQuery) use ($employeeId) {
    //                     $subQuery->where('employee_id', $employeeId);
    //                 });
    //         });
    //     }

    //     // --- PARTIE 2: Chargement et filtrage des sections.tasks (les tâches à l'intérieur des plannings) ---
    //     $query->with([
    //         'sections',
    //         'sections.tasks' => function ($taskQuery) use ($user, $loggedInUserId, $employeeId) {
    //             // !!! AJOUT DE LA LOGIQUE DE TRI ICI !!!
    //             $taskQuery->orderBy('due_on', 'desc'); // Ou 'due_date' si c'est le nom de votre colonne

    //             // Les responsables (admin, president, interim-president) voient TOUTES les tâches
    //             if ($user->hasRole('admin') || $user->hasRole('president') || $user->hasRole('interim-president')) {
    //                 // Pas de filtre sur les tâches ici. Elles seront toutes chargées.
    //             }
    //             // Le responsable d'un département 'is_responsible' du département verra toutes les tâches de son département
    //             else if ($user->target->is_responsible) {
    //                 $departmentId = $user->target->department_id;

    //                 $taskQuery->where(function ($q) use ($departmentId, $loggedInUserId, $employeeId) {
    //                     // S'assure que la tâche est soit du département du responsable,
    //                     // soit créée par le responsable lui-même, soit assignée au responsable
    //                     if ($departmentId) {
    //                         $q->where('department_id', $departmentId)
    //                             ->orWhere('created_by', $loggedInUserId)
    //                             ->orWhereHas('assignees', function ($subQuery) use ($employeeId) {
    //                                 $subQuery->where('employee_id', $employeeId);
    //                             });
    //                     } else {
    //                         // Fallback si pas de département pour le responsable (le responsable est créateur ou assigné)
    //                         $q->where('created_by', $loggedInUserId)
    //                             ->orWhereHas('assignees', function ($subQuery) use ($employeeId) {
    //                                 $subQuery->where('employee_id', $employeeId);
    //                             });
    //                     }
    //                 });
    //             }
    //             // Les collaborateurs (utilisateurs simples) verront leurs tâches ou les tâches qu'on leur a assigné
    //             else {
    //                 $taskQuery->where(function ($q) use ($loggedInUserId, $employeeId) {
    //                     $q->where('created_by', $loggedInUserId) // L'utilisateur est le créateur de la tâche
    //                         ->orWhereHas('assignees', function ($subQuery) use ($employeeId) {
    //                             $subQuery->where('employee_id', $employeeId);
    //                         });
    //                 });
    //             }
    //         },
    //         // Le reste des relations pour les tâches doit rester hors de la closure de 'sections.tasks'
    //         // pour qu'elles soient appliquées après le filtrage et le tri de 'sections.tasks'
    //         'sections.tasks.comments',
    //         'sections.tasks.parent',
    //         'sections.tasks.assignees',
    //         'sections.tasks.subtasks',
    //         'sections.tasks.blockingTasks',
    //         'sections.tasks.blockedTasks',
    //         'sections.tasks.taskTags'
    //     ]);

    //     $searchableColumns = [
    //         'name',
    //         'description',
    //         'created_by',
    //         'department_id',
    //         'parent_id',
    //     ];

    //     $query = $this->applyDynamicSearch($query, $request, $searchableColumns);
    //     $query = $this->applyDynamicPagination($query, $request, $searchableColumns);

    //     return TaskPlanningListResource::collection($query);
    // }

    // public function findByUuid(string $uuid): ?TaskPlanning
    // {
    //     $planning = TaskPlanning::where('uuid', $uuid)->first();
    //     if (!$planning) {
    //         throw new ModelNotFoundException('Planning non trouvé');
    //     }
    //     return $planning->fresh([
    //         'owner',
    //         'creator',
    //         'editor',
    //         'department',
    //         'sections.tasks' => function ($taskQuery) {
    //             $taskQuery->orderBy('due_on', 'desc');
    //         },
    //         'sections.tasks.comments',
    //         'sections.tasks.parent',
    //         'sections.tasks.assignees',
    //         'sections.tasks.subtasks',
    //         'sections.tasks.subtasks' => function ($taskQuery) {
    //             $taskQuery->orderBy('due_on', 'desc');
    //         },
    //         'sections.tasks.blockingTasks',
    //         'sections.tasks.blockedTasks',
    //         'sections.tasks.comments',
    //         'sections.tasks.taskTags'
    //     ]);
    // }

    public function findByUuid(string $uuid): ?TaskPlanning
    {
        $planning = TaskPlanning::where('uuid', $uuid)->first();

        if (!$planning) {
            throw new ModelNotFoundException('Planning non trouvé');
        }

        $user = Auth::user();
        $employee = $user->target()->withTrashed()->first();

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
                    ->whereHas('assignees', fn($sub) => $sub->whereIn('employees.department_id', $allowedIds))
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

    public function findById(int $id): ?TaskPlanning
    {
        $planning = TaskPlanning::where('id', $id)->first();
        if (!$planning) {
            throw new ModelNotFoundException('Planning non trouvé');
        }
        $user = Auth::user();
        $employee = $user->target()->withTrashed()->first();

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
                    ->whereHas('assignees', fn($sub) => $sub->whereIn('employees.department_id', $allowedIds))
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

            $planning->load([
                'sections.tasks' => function ($q) {
                    $q->with(['subtasks', 'comments', 'assignees', 'blockingTasks', 'blockedTasks', 'taskTags']);
                },
            ]);

            foreach ($planning->sections as $section) {
                foreach ($section->tasks as $task) {
                    $this->deleteTaskRecursively($task);
                }
            }

            $planning->sections()->delete();


            $planning->delete();

            return true;
        });
    }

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
