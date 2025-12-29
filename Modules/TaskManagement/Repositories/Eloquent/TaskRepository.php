<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\BusinessRuleException;
use Illuminate\Database\Eloquent\Builder;
use Modules\TaskManagement\Entities\Task;
use Modules\HRManagement\Entities\Employee;
use Modules\TaskManagement\Entities\Section;
use Modules\HRManagement\Entities\Department;
use Modules\TaskManagement\Entities\TaskPlanning;
use Modules\TaskManagement\Transformers\TaskResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\TaskManagement\Transformers\TaskListResource;
use Modules\TaskManagement\Transformers\TaskPlanningResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Eloquent\EmployeeRepository;
use Modules\TaskManagement\Repositories\Contracts\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface
{

    use DynamicQueryTrait;
    public function __construct(
        private EmployeeRepository $employeeRepository,
    ) {}

    public function getAllTasksForGeneralPlanning(Request $request): AnonymousResourceCollection
    {

        $query = Task::query()->whereNull('parent_id')->with([
            'creator',
            'section',
            'assignees',
            'parent',
            'subtasks',
            'blockingTasks',
            'blockedTasks',
            'comments',
            'taskTags',
            'section.planning',

        ])->orderBy('due_on', 'desc');
        $searchableColumns = [
            'description',
            'name',
            'weight',
            'status',
            'due_on',
            'due_date',
            'is_completed',
            'completed_at',
            'priority',
            'order',
        ];

        $query = $this->applyDynamicSearch($query, $request, $searchableColumns);
        $query = $this->applyDynamicPagination($query, $request);

        return TaskResource::collection($query);
    }

    public function create(Section $section, array $data): Task
    {
        Log::info($data);
        return DB::transaction(function () use ($section, $data) {

            $data['section_id'] = $section->id;

            $data['parent_id'] = $data['parent_id'] ?? null;

            $task = Task::create($data);

            if (isset($data['assignee_id']) && !empty($data['assignee_id'])) {
                $task->assignees()->sync($data['assignee_id']);
            }


            $task->update([
                'status' => 'pending',
            ]);
            return $task;
        });
    }

    public function update(Section $section, Task $task, array $data): Task
    {
        $data['section_id'] = $section->id;
        $task->update($data);

        if (isset($data['assignee_id']) && is_array($data['assignee_id']) && !empty($data['assignee_id'])) {
            $task->assignees()->sync($data['assignee_id']);
        }
        $task->update([
            'status' => 'pending',
        ]);
        return $task;
    }

    public function delete(Section $section, Task $task): bool
    {
        return $task->delete();
    }

    public function findByUuid(Section $section, string $uuid): Task
    {
        $task = Task::with(['creator', 'editor', 'section', 'assignees', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags'])->whereUuid($uuid)->first();
        if (!$task) {
            throw new ModelNotFoundException('Tâche non trouvée');
        }
        return $task;
    }

    public function findById(Section $section, int $id): Task
    {
        $task = Task::with(['creator', 'editor', 'section', 'assignees', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags'])->whereId($id)->first();
        if (!$task) {
            throw new ModelNotFoundException('Tâche non trouvée');
        }
        return $task;
    }

    public function getAll(Section $section, Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();

        $user_id = $user->id;
        $employee = $user->target;
        $employeeId = $employee?->id;

        $tasks = Task::query()
            ->whereNull('parent_id')
            ->where(function ($query) use ($employeeId, $user_id) {
                $query->where('created_by', $user_id)
                    ->orWhereHas('assignees', function ($subQuery) use ($employeeId) {
                        $subQuery->where('employees.id', $employeeId);
                    });
            })->where('section_id', $section->id)->with(['assignees', 'creator'])->latest()->paginate($request->input('per_page', 15));

        return TaskListResource::collection($tasks);
    }

    // public function assigneeTask(Task $task, array $data): Task
    // {
    //     return DB::transaction(function () use ($task, $data) {
    //         $assigneeIds = $data['assignee_id'] ?? [];

    //         foreach ($assigneeIds as $employeeId) {
    //             //$employee = Employee::find($employeeId);
    //             $employee = $this->employeeRepository->findById($employeeId);
    //             // Vérifier les chevauchements
    //             $existingTaskForEmployee = Task::whereHas('assignees', function($query) use ($employeeId) {
    //                 $query->where('employee_id', $employeeId);
    //             })
    //                 ->where('id', '!=', $task->id)
    //                 ->whereNotNull('start_on')
    //                 ->whereNotNull('due_on')
    //                 ->where(function ($query) use ($task) {
    //                     $query->where('start_on', '<=', $task->due_on)
    //                     ->where('due_on', '>=', $task->start_on);
    //                 })
    //                 ->exists();

    //             if ($existingTaskForEmployee) {
    //                 throw new BusinessRuleException(
    //                     "L'employé {$employee->full_name} est déjà assigné à une tâche qui chevauche la période de cette tâche."
    //                 );
    //             }
    //         }

    //         $task->assignees()->sync($assigneeIds);
    //         $task->update(['status' => 'pending']);

    //         return $task->load('assignees');
    //     });
    // }

    public function assigneeTask(Task $task, array $data): Task
    {
        return DB::transaction(function () use ($task, $data) {
            $assigneeIds = $data['assignee_id'] ?? [];

            foreach ($assigneeIds as $employeeId) {
                // Récupérer l'employé avec son nom complet
                $employee = $this->employeeRepository->findById($employeeId);

                $employeeName = $employee->first_name . ' ' . $employee->last_name;

                // Rechercher s'il y a une tâche en conflit
                $conflictingTask = Task::whereHas('assignees', function ($query) use ($employeeId) {
                    $query->where('employee_id', $employeeId);
                })
                    ->where('id', '!=', $task->id)
                    ->whereNotNull('start_on')
                    ->whereNotNull('due_on')
                    ->where(function ($query) use ($task) {
                        $query->where('start_on', '<=', $task->due_on)
                            ->where('due_on', '>=', $task->start_on);
                    })
                    ->select('id', 'name', 'start_on', 'due_on')
                    ->first();

                if ($conflictingTask) {
                    // Calculer la période de chevauchement réelle 
                    $overlapStart = max($task->start_on, $conflictingTask->start_on);
                    $overlapEnd   = min($task->due_on,   $conflictingTask->due_on);

                    $period = $overlapStart->format('d/m/Y') . ' - ' . $overlapEnd->format('d/m/Y');

                    throw new BusinessRuleException(
                        "L'employé **{$employeeName}** est déjà assigné à la tâche « {$conflictingTask->name} » pendant la période chevauchante du **{$period}**."
                    );
                }
            }

            // Pas de conflit → on assigne
            $task->assignees()->sync($assigneeIds);
            $task->update(['status' => 'pending']);

            return $task->load('assignees');
        });
    }


    public function completeTask(Task $task): Task
    {

        $completed = $task->is_completed;
        if (!$completed) {
            $task->update([
                'is_completed' => true,
                'completed_at' => now(),
                'status' => 'completed',
            ]);

            //  Mettre à jour le planning 
            $planning = $task->section->planning()->first();
            if ($planning) {
                $rate = $planning->execution_rate; // déclenche l'accessor
                if ($rate >= 100) {
                    $planning->update([
                        'is_completed' => true,
                        'completed_at' => now(),
                    ]);
                } else {
                    if ($planning->is_completed) {
                        $planning->update([
                            'is_completed' => false,
                            'completed_at' => null,
                        ]);
                    }
                }
            }
        } else {
            $task->update([
                'is_completed' => false,
                'completed_at' => null,
                'status' => 'pending',
            ]);

            //  Mettre à jour le planning 
            $planning = $task->section->planning()->first();
            if ($planning) {
                $rate = $planning->execution_rate; // déclenche l'accessor
                if ($rate < 100) {
                    $planning->update([
                        'is_completed' => false,
                        'completed_at' => null,
                    ]);
                } else {
                    if ($planning->is_completed) {
                        $planning->update([
                            'is_completed' => true,
                            'completed_at' => now(),
                        ]);
                    }
                }
            }
        }
        return $task->fresh(['assignees', 'creator', 'section', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags', 'section.planning']);
    }

    public function archiveTask(Task $task): Task
    {
        $archived = $task->is_archived;
        if (!$archived) {
            $task->update([
                'is_archived' => true,
                'archived_at' => now(),
            ]);
        } else {
            $task->update([
                'is_archived' => false,
                'archived_at' => null,
            ]);
        }
        return $task;
    }

    public function myTasks(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();

        $user_id = $user->id;
        $employee = $user->target;
        $employeeId = $employee?->id;

        $tasks = Task::query()
            ->whereNull('parent_id')
            ->whereHas('assignees', function ($subQuery) use ($employeeId) {
                $subQuery->where('employees.id', $employeeId);
            })->with(['assignees', 'creator', 'section', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags', 'section.planning',])->orderBy('created_at', 'desc')->paginate($request->input('per_page', 15));

        return TaskListResource::collection($tasks);
    }

    // Tâches assignées par plannings à l'utilisateur connecté
    public function myTasksAssignedByPlannings(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $employee = $user->target()->withTrashed()->first();

        $employeeId = $employee->id;

        $plannings = TaskPlanning::query()
            ->whereHas('sections.tasks.assignees', function ($q) use ($employeeId) {
                $q->where('employee_id', $employeeId);
            })
            ->with([
                'owner',
                'creator',
                'editor',
                'department',
                'sections' => fn($q) => $q->withCount('tasks'),
                'sections.tasks' => function ($taskQuery) use ($employeeId) {
                    $taskQuery->whereHas('assignees', fn($q) => $q->where('employee_id', $employeeId))
                        ->with([
                            'assignees.user',
                            'parent',
                            'subtasks',
                            'comments',
                            'blockingTasks',
                            'blockedTasks',
                            'taskTags'
                        ])
                        ->orderBy('due_on', 'desc');
                },
            ])
            ->orderBy('updated_at', 'desc')
            ->get();

        return TaskPlanningResource::collection($plannings);
    }

    public function myDepartmentPlannings(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user()->loadMissing('target');

        if (!$user->hasPermissionTo('view_entity_plannings')) {
            throw new BusinessRuleException('Vous n\'avez pas la permission de voir les plannings d\'entité.');
        }

        $employee = $user->target;

        if (!$employee?->department_id) {
            throw new BusinessRuleException('Vous n\'avez pas le département.');
        }

        $allowedDepartmentIds = $this->getDepartmentTreeIds($employee->department_id);

        $plannings = TaskPlanning::with([
            'owner',
            'creator',
            'editor',
            'department',
            'sections.tasks' => fn($q) => $q
                ->whereHas('assignees', fn($sub) => $sub->whereIn('employees.department_id', $allowedDepartmentIds))
                ->with(['assignees.user', 'parent', 'subtasks', 'comments'])
                ->orderBy('due_on', 'desc'),
            'sections' => fn($q) => $q->withCount('tasks')
        ])
            ->where(function ($q) use ($allowedDepartmentIds) {
                $q->whereIn('department_id', $allowedDepartmentIds)
                    ->orWhereHas(
                        'sections.tasks.assignees',
                        fn($sub) =>
                        $sub->whereIn('employees.department_id', $allowedDepartmentIds)
                    );
            })
            ->orderBy('created_at', 'desc')
            ->get();

        
            return TaskPlanningResource::collection($plannings);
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

    // Définir tous les statuts possibles pour les tâches
    protected array $allTaskStatuses = ['assigned', 'pending', 'in_progress', 'completed', 'overdue', 'archived', 'cancelled'];


    public function getTasksStatisticsAndLatest(array $filters = []): array
    {
        $user = Auth::user();
        $user_id = $user->id;
        $employee = $user->target;
        $employeeId = $employee?->id;
        $loggedInUserId = $user->id;

        // Requête de base pour les tâches visibles par l'utilisateur connecté
        $baseQuery = Task::query();

        // --- PARTIE 1: Appliquer les filtres de visibilité basés sur les rôles et le département ---

        // Les responsables (admin, president, interim-president)
        if ($user->hasRole('admin') || $user->hasRole('president') || $user->hasRole('interim-president')) {
            // Pour les admins, la baseQuery contient TOUTES les tâches.
            // Nous allons ensuite construire les scopes spécifiques pour "mes tâches" et "autres tâches"
            // à partir de cette baseQuery.
        }
        // Le responsable d'un département
        else if ($user->target->is_responsible) {
            $departmentId = $user->target->department_id;

            // La requête de base pour un responsable de département inclut :
            // - Les tâches de son département
            // - Les tâches qu'il a créées
            // - Les tâches qui lui sont assignées
            $baseQuery->where(function ($q) use ($departmentId, $loggedInUserId, $employeeId) {
                if ($departmentId) {
                    $q->where('department_id', $departmentId)
                        ->orWhere('created_by', $loggedInUserId)
                        ->orWhereHas('assignees', function ($subQuery) use ($employeeId) {
                            $subQuery->where('employees.id', $employeeId);
                        });
                } else {
                    $q->where('created_by', $loggedInUserId)
                        ->orWhereHas('assignees', function ($subQuery) use ($employeeId) {
                            $subQuery->where('employees.id', $employeeId);
                        });
                }
            });
        }
        // Les collaborateurs (utilisateurs simples)
        else {
            // Pour les utilisateurs simples, la baseQuery est limitée à leurs tâches créées ou assignées
            $baseQuery->where(function ($q) use ($loggedInUserId, $employeeId) {
                $q->where('created_by', $loggedInUserId)
                    ->orWhereHas('assignees', function ($subQuery) use ($employeeId) {
                        $subQuery->where('employees.id', $employeeId);
                    });
            });
        }

        // --- PARTIE 2: Appliquer les filtres supplémentaires de la requête (department_id, planning_id) ---
        // Ces filtres s'appliquent sur la baseQuery déjà filtrée par visibilité
        if (isset($filters['department_id'])) {
            $baseQuery->where('department_id', $filters['department_id']);
        }
        if (isset($filters['planning_id'])) {
            $baseQuery->whereHas('section', function ($sectionQuery) use ($filters) {
                $sectionQuery->where('task_planning_id', $filters['planning_id']);
            });
        }

        $myTasksQuery = (clone $baseQuery);
        $otherTasksQuery = null; // Sera initialisé seulement pour les responsables

        if ($user->hasRole('admin') || $user->hasRole('president') || $user->hasRole('interim-president') || ($user->target && $user->target->is_responsible)) {
            // Pour les responsables, "Mes Tâches" sont celles qui leur sont assignées OU qu'ils ont créées
            $myTasksQuery->where(function ($q) use ($loggedInUserId, $employeeId) {
                $q->where('created_by', $loggedInUserId)
                    ->orWhereHas('assignees', function ($subQuery) use ($employeeId) {
                        $subQuery->where('employees.id', $employeeId);
                    });
            });

            $otherTasksQuery = (clone $baseQuery);
            $otherTasksQuery->where(function ($q) use ($loggedInUserId, $employeeId) {
                $q->where('created_by', '!=', $loggedInUserId)
                    ->whereDoesntHave('assignees', function ($subQuery) use ($employeeId) {
                        $subQuery->where('employees.id', $employeeId);
                    });
            });

            // Si le responsable a un department_id, les "autres tâches" doivent aussi être de son département
            if ($user->target && $user->target->is_responsible && $user->target->department_id) {
                $departmentId = $user->target->department_id;
                $otherTasksQuery->where('department_id', $departmentId);
            }
            // S'il n'y a pas de department_id mais qu'il est responsable, cela ne devrait pas arriver
            // ou signifierait qu'il voit toutes les "autres" tâches non personnelles (ce qui est le cas pour les admins).

        } else {
            // Pour les utilisateurs simples, toutes les tâches visibles sont "Mes Tâches"
            // (La baseQuery a déjà été filtrée pour ne montrer que les siennes)
        }


        // ------------------------------------------------------------------------------------------------
        // Fonctions utilitaires pour calculer les stats
        // ------------------------------------------------------------------------------------------------

        $calculateStats = function (Builder $query, $userId = null) {
            $now = Carbon::now();

            $total = $query->count();

            // Initialiser les statuts avec 0
            $tasksByStatus = array_fill_keys($this->allTaskStatuses, 0);

            // Obtenir les comptes réels
            $rawCounts = (clone $query)
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();

            // Fusionner les comptes réels dans le tableau initialisé
            foreach ($rawCounts as $status => $count) {
                $tasksByStatus[$status] = $count;
            }

            // Calculer les tâches en retard (overdue)
            // Une tâche est en retard si elle n'est pas complétée/archivée/annulée et que sa date d'échéance est passée
            $overdueCount = (clone $query)
                ->whereNotIn('status', ['completed', 'archived', 'cancelled']) // Exclure les statuts terminaux
                ->whereNotNull('due_on') // Doit avoir une date d'échéance
                ->whereDate('due_on', '<', $now->format('Y-m-d')) // Date d'échéance passée
                ->count();
            $tasksByStatus['overdue'] = $overdueCount;

            $latest = (clone $query)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(['id', 'uuid', 'name', 'status', 'created_at']);

            return [
                'total_tasks' => $total,
                'tasks_by_status' => $tasksByStatus,
                'latest_tasks' => $latest,
            ];
        };

        // ------------------------------------------------------------------------------------------------
        // Générer les stats finales
        // ------------------------------------------------------------------------------------------------

        $response = [];

        // Les stats des tâches de l'utilisateur connecté
        $response['my_tasks_stats'] = $calculateStats($myTasksQuery, $loggedInUserId);

        // Si l'utilisateur est un responsable et qu'il y a des "autres tâches" à afficher
        if ($otherTasksQuery) {
            $response['other_tasks_stats'] = $calculateStats($otherTasksQuery);
        }

        // Pour compatibilité et si un seul bloc de stats est nécessaire pour l'utilisateur simple
        if (!$otherTasksQuery) {
            $response['total_tasks'] = $response['my_tasks_stats']['total_tasks'];
            $response['tasks_by_status'] = $response['my_tasks_stats']['tasks_by_status'];
            $response['latest_tasks'] = $response['my_tasks_stats']['latest_tasks'];
        }

        return $response;
    }
    
}
