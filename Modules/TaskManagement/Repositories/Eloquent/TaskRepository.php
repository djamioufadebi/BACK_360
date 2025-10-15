<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Entities\Section;
use Modules\TaskManagement\Transformers\TaskResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\TaskManagement\Transformers\TaskListResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Contracts\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface
{
    public function create(array $data, Section $section): Task
    {
        return DB::transaction(function () use ($data, $section) {

            $data['section_id'] = $section->id;

            $data['parent_id'] = $data['parent_id'] ?? null;

            $task = Task::create($data);

            if (isset($data['assignee_id']) && !empty($data['assignee_id'])) {
                $task->assignees()->sync($data['assignee_id']);
            }


            $task->update([
                'status' => 'assigned',
            ]);
            return $task;
        });
    }

    public function update(Task $task, array $data, Section $section): Task
    {
        $data['section_id'] = $section->id;
        $task->update($data);

        if (isset($data['assignee_id']) && !empty($data['assignee_id'])) {
            $task->assignees()->sync($data['assignee_id']);
        }
        $task->update([
            'status' => 'assigned',
        ]);
        return $task;
    }

    public function delete(Task $task, Section $section): bool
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

    public function getAll(Request $request, Section $section): AnonymousResourceCollection
    {
        $user_id = Auth::id();

        $tasks = Task::query()
            ->whereNull('parent_id')
            ->where(function ($query) use ($user_id, $section) {
                $query->where('created_by', $user_id)
                    ->orWhereHas('assignees', function ($subQuery) use ($user_id) {
                        $subQuery->where('users.id', $user_id);
                    });
            })->where('section_id', $section->id)->with(['assignees', 'creator'])->latest()->paginate($request->input('per_page', 15));

        return TaskListResource::collection($tasks);
    }

    public function assigneeTask(Task $task, array $data): Task
    {
        if (isset($data['assignee_id']) && !empty($data['assignee_id'])) {
            $task->assignees()->sync($data['assignee_id']);
        }

        $task->update([
            'status' => 'assigned',
        ]);

        return $task->load('assignees');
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
        } else {
            $task->update([
                'is_completed' => false,
                'completed_at' => null,
                'status' => 'assigned',
            ]);
        }
        return $task;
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
        $user_id = Auth::id();

        $tasks = Task::query()
            ->whereNull('parent_id')
            ->where(function ($query) use ($user_id) {
                $query->where('created_by', $user_id)
                    ->orWhereHas('assignees', function ($subQuery) use ($user_id) {
                        $subQuery->where('users.id', $user_id);
                    });
            })->with(['assignees', 'creator', 'section', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags', 'section.planning',])->orderBy('created_at', 'desc')->paginate($request->input('per_page', 15));

        return TaskListResource::collection($tasks);
    }


    // Définir tous les statuts possibles pour les tâches
    protected array $allTaskStatuses = ['assigned', 'in_progress', 'completed', 'overdue', 'archived', 'cancelled'];

    /**
     * Récupère des statistiques et la liste des dernières tâches.
     * Les statistiques et tâches sont filtrées en fonction des permissions de l'utilisateur connecté.
     *
     * @param array $filters Filtres optionnels (e.g., department_id, planning_id)
     * @return array
     */
    public function getTasksStatisticsAndLatest(array $filters = []): array
    {
        $user = Auth::user();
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
            $baseQuery->where(function ($q) use ($departmentId, $loggedInUserId) {
                if ($departmentId) {
                    $q->where('department_id', $departmentId)
                      ->orWhere('created_by', $loggedInUserId)
                      ->orWhereHas('assignees', function ($subQuery) use ($loggedInUserId) {
                          $subQuery->where('user_id', $loggedInUserId);
                      });
                } else {
                    $q->where('created_by', $loggedInUserId)
                      ->orWhereHas('assignees', function ($subQuery) use ($loggedInUserId) {
                          $subQuery->where('user_id', $loggedInUserId);
                      });
                }
            });
        }
        // Les collaborateurs (utilisateurs simples)
        else {
            // Pour les utilisateurs simples, la baseQuery est limitée à leurs tâches créées ou assignées
            $baseQuery->where(function ($q) use ($loggedInUserId) {
                $q->where('created_by', $loggedInUserId)
                  ->orWhereHas('assignees', function ($subQuery) use ($loggedInUserId) {
                      $subQuery->where('user_id', $loggedInUserId);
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

        // ------------------------------------------------------------------------------------------------
        // Logique de séparation des tâches pour les responsables
        // ------------------------------------------------------------------------------------------------

        $myTasksQuery = (clone $baseQuery);
        $otherTasksQuery = null; // Sera initialisé seulement pour les responsables

        if ($user->hasRole('admin') || $user->hasRole('president') || $user->hasRole('interim-president') || ($user->target && $user->target->is_responsible)) {
            // Pour les responsables, "Mes Tâches" sont celles qui leur sont assignées OU qu'ils ont créées
            $myTasksQuery->where(function ($q) use ($loggedInUserId) {
                $q->where('created_by', $loggedInUserId)
                  ->orWhereHas('assignees', function ($subQuery) use ($loggedInUserId) {
                      $subQuery->where('user_id', $loggedInUserId);
                  });
            });

            // "Autres Tâches" pour un responsable sont celles de son périmètre
            // MAIS qui ne sont NI créées par lui NI assignées à lui
            $otherTasksQuery = (clone $baseQuery);
            $otherTasksQuery->where(function ($q) use ($loggedInUserId) {
                $q->where('created_by', '!=', $loggedInUserId)
                  ->whereDoesntHave('assignees', function ($subQuery) use ($loggedInUserId) {
                      $subQuery->where('user_id', $loggedInUserId);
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
            // Une tâche est en retard si elle n'est pas complétée/archivée/annulée
            // et que sa date d'échéance est passée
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


    /**
     * Récupère des statistiques et la liste des dernières tâches.
     * Les statistiques et tâches sont filtrées en fonction des permissions de l'utilisateur connecté.
     *
     * @param array $filters Filtres optionnels (e.g., department_id, planning_id)
     * @return array
     */
    // public function getTasksStatisticsAndLatest(array $filters = []): array
    // {
    //     $user = Auth::user();
    //     $loggedInUserId = $user->id;

    //     // Construire la requête de base pour les tâches
    //     $query = Task::query();
    //     if ($user->hasRole('admin') || $user->hasRole('president') || $user->hasRole('interim-president')) {
    //         // Pas de filtre sur la requête de base pour ces rôles.
    //     }
    //     // Le responsable d'un département verra toutes les tâches de son département
    //     else if ($user->target->is_responsible) {
    //         $departmentId = $user->target->department_id;

    //         $query->where(function ($q) use ($departmentId, $loggedInUserId) {
    //             if ($departmentId) {
    //                 $q->where('department_id', $departmentId)
    //                   ->orWhere('created_by', $loggedInUserId)
    //                   ->orWhereHas('assignees', function ($subQuery) use ($loggedInUserId) {
    //                       $subQuery->where('user_id', $loggedInUserId);
    //                   });
    //             } else {
    //                 $q->where('created_by', $loggedInUserId)
    //                   ->orWhereHas('assignees', function ($subQuery) use ($loggedInUserId) {
    //                       $subQuery->where('user_id', $loggedInUserId);
    //                   });
    //             }
    //         });
    //     }
    //     // Les collaborateurs (utilisateurs simples) verront leurs tâches ou les tâches qu'on leur a assigné
    //     else {
    //         $query->where(function ($q) use ($loggedInUserId) {
    //             $q->where('created_by', $loggedInUserId)
    //               ->orWhereHas('assignees', function ($subQuery) use ($loggedInUserId) {
    //                   $subQuery->where('user_id', $loggedInUserId);
    //               });
    //         });
    //     }

    //     // --- PARTIE 2: Appliquer les filtres supplémentaires de la requête (department_id, planning_id) ---
    //     // Ces filtres s'appliquent en PLUS des filtres de visibilité
    //     if (isset($filters['department_id'])) {
    //         $query->where('department_id', $filters['department_id']);
    //     }
    //     // Le filtre 'user_id' dans $filters n'est plus pertinent ici car la visibilité est déjà basée sur Auth::id().
    //     if (isset($filters['planning_id'])) {
    //         $query->whereHas('section', function ($sectionQuery) use ($filters) {
    //             $sectionQuery->where('task_planning_id', $filters['planning_id']);
    //         });
    //     }

    //     // 1. Nombre total de tâches
    //     $totalTasks = $query->count();

    //     // 2. Nombre de tâches par statut
    //     $tasksByStatus = (clone $query)
    //         ->select('status', DB::raw('count(*) as count'))
    //         ->groupBy('status')
    //         ->pluck('count', 'status')
    //         ->toArray();

    //     // 3. Les 5 dernières tâches
    //     $latestTasks = (clone $query)
    //         ->orderBy('created_at', 'desc')
    //         ->limit(5)
    //         ->get(['id', 'uuid', 'name', 'status', 'created_at']);

    //     return [
    //         'total_tasks' => $totalTasks,
    //         'tasks_by_status' => $tasksByStatus,
    //         'latest_tasks' => $latestTasks,
    //     ];
    // }


}
