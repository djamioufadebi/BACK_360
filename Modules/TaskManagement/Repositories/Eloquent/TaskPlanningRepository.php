<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Auth;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\TaskManagement\Entities\TaskPlanning;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Transformers\TaskPlanningListResource;
use Modules\TaskManagement\Repositories\Contracts\TaskPlanningInterface;

class TaskPlanningRepository implements TaskPlanningInterface
{
    use DynamicQueryTrait;
    public function all(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user(); 
        $loggedInUserId = $user->id;

        $query = TaskPlanning::query(); 

        // 1- Les responsables (admin, president, interim-president) voient TOUS les plannings
        if ($user->hasRole('admin') || $user->hasRole('president') || $user->hasRole('interim-president')) {
            // Pas de filtre sur la requête principale TaskPlanning
            // Ils verront tous les TaskPlannings
        }
        // 2- Le responsable d'un département verra tous les plannings de son département
        else if ($user->target->is_responsible) {
            $departmentId = $user->target->department_id; 

            if ($departmentId) {
                // Le responsable de département voit les plannings de son département
                // OU les plannings qu'il a créés
                // OU les plannings qui contiennent des tâches qui lui sont assignées
                $query->where(function ($q) use ($departmentId, $loggedInUserId) {
                    $q->where('department_id', $departmentId)
                      ->orWhere('created_by', $loggedInUserId)
                      ->orWhereHas('sections.tasks.assignees', function ($subQuery) use ($loggedInUserId) {
                          $subQuery->where('user_id', $loggedInUserId);
                      });
                });
            } else {
                // Fallback si pas de département : voit les siens ou ceux avec des tâches assignées
                $query->where(function ($q) use ($loggedInUserId) {
                    $q->where('created_by', $loggedInUserId)
                      ->orWhereHas('sections.tasks.assignees', function ($subQuery) use ($loggedInUserId) {
                          $subQuery->where('user_id', $loggedInUserId);
                      });
                });
            }
        }
        // 3- Les utilisateurs simples verront les plannings qu'ils ont créés OU
        // les plannings qui contiennent des tâches qui leur sont assignées.
        else {
            $query->where(function ($q) use ($loggedInUserId) {
                $q->where('created_by', $loggedInUserId)
                  ->orWhereHas('sections.tasks.assignees', function ($subQuery) use ($loggedInUserId) {
                      $subQuery->where('user_id', $loggedInUserId);
                  });
            });
        }

        // --- PARTIE 2: Chargement et filtrage des sections.tasks (les tâches à l'intérieur des plannings) ---
        // Cette partie est correcte pour la visibilité des tâches une fois le planning chargé
        $query->with([
            'sections',
            'sections.tasks' => function ($taskQuery) use ($user, $loggedInUserId) {
                // Les responsables (admin, president, interim-president) voient TOUTES les tâches
                if ($user->hasRole('admin') || $user->hasRole('president') || $user->hasRole('interim-president')) {
                    // Pas de filtre sur les tâches ici. Elles seront toutes chargées.
                }
                // Le responsable d'un département 'is_responsible' du département verra toutes les tâches de son département
                else if ($user->target->is_responsible) {
                    $departmentId = $user->target->department_id; 

                    $taskQuery->where(function ($q) use ($departmentId, $loggedInUserId) {
                        // S'assure que la tâche est soit du département du responsable,
                        // soit créée par le responsable lui-même, soit assignée au responsable
                        if ($departmentId) {
                            $q->where('department_id', $departmentId)
                              ->orWhere('created_by', $loggedInUserId)
                              ->orWhereHas('assignees', function ($subQuery) use ($loggedInUserId) {
                                $subQuery->where('user_id', $loggedInUserId);
                              });
                        } else {
                            // Fallback si pas de département pour le responsable (le responsable est créateur ou assigné)
                            $q->where('created_by', $loggedInUserId) // Correction ici, il faut l'orWhere pour le créateur du responsable
                              ->orWhereHas('assignees', function ($subQuery) use ($loggedInUserId) {
                                $subQuery->where('user_id', $loggedInUserId);
                              });
                        }
                    });
                }
                // Les collaborateurs (utilisateurs simples) verront leurs tâches ou les tâches qu'on leur a assigné
                else {
                    $taskQuery->where(function ($q) use ($loggedInUserId) {
                        $q->where('created_by', $loggedInUserId) // L'utilisateur est le créateur de la tâche
                          ->orWhereHas('assignees', function ($subQuery) use ($loggedInUserId) {
                              $subQuery->where('user_id', $loggedInUserId);
                          });
                    });
                }
            },
            'sections.tasks.comments',
            'sections.tasks.parent',
            'sections.tasks.assignees',
            'sections.tasks.subtasks',
            'sections.tasks.blockingTasks',
            'sections.tasks.blockedTasks',
            'sections.tasks.taskTags'
        ]);

        $searchableColumns = [
            'name',
            'description',
            'created_by',
            'department_id',
            'parent_id',
        ];

        $query = $this->applyDynamicSearch($query, $request, $searchableColumns);
        $query = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return TaskPlanningListResource::collection($query);
    }
    
    // public function all(Request $request): AnonymousResourceCollection
    // {
    //     // Récupérer l'ID de l'utilisateur connecté
    //     $loggedInUserId = Auth::id(); // ou Auth::user()->id; si vous avez l'objet User

    //     $query = TaskPlanning::with([
    //         'sections',
    //         'sections.tasks' => function ($query) use ($loggedInUserId) {
    //             // Filtre les tâches pour n'inclure que celles assignées à l'utilisateur connecté
    //             $query->whereHas('assignees', function ($subQuery) use ($loggedInUserId) {
    //                 $subQuery->where('user_id', $loggedInUserId); 
    //                 $subQuery->orWhere('created_by', $loggedInUserId); 
    //             });
    //         },
    //         'sections.tasks.comments',
    //         'sections.tasks.parent',
    //         'sections.tasks.assignees', // Vous voulez toujours charger les assignés, même après le filtre
    //         'sections.tasks.subtasks',
    //         'sections.tasks.blockingTasks',
    //         'sections.tasks.blockedTasks',
    //         'sections.tasks.taskTags'
    //     ]);

    //     $searchableColumns = [
    //         'name',
    //         'description',
    //         'owner_id',
    //         'department_id',
    //         'parent_id',
    //     ];

    //     $query = $this->applyDynamicSearch($query, $request, $searchableColumns);
    //     $query = $this->applyDynamicPagination($query, $request, $searchableColumns);

    //     return TaskPlanningListResource::collection($query);
    // }
  

    public function findByUuid(string $uuid): ?TaskPlanning
    {
        $planning = TaskPlanning::where('uuid', $uuid)->first();
        if(!$planning){
            throw new ModelNotFoundException('Planning non trouvé');
        }
        return $planning->fresh([
            'owner', 
            'creator', 
            'editor', 
            'department', 
            'sections', 
            'sections.tasks', 
            'sections.tasks.comments', 
            'sections.tasks.parent', 
            'sections.tasks.assignees', 
            'sections.tasks.subtasks', 
            'sections.tasks.blockingTasks', 
            'sections.tasks.blockedTasks', 
            'sections.tasks.comments', 
            'sections.tasks.taskTags'
        ]);
    }

    public function findById(int $id): ?TaskPlanning
    {
        $planning = TaskPlanning::where('id', $id)->first();
        if(!$planning){
            throw new ModelNotFoundException('Planning non trouvé');
        }
        return $planning->fresh(['owner', 
            'creator', 
            'editor', 
            'department', 
            'sections',
            'sections.tasks', 
            'sections.tasks.comments', 
            'sections.tasks.parent', 
            'sections.tasks.assignees', 
            'sections.tasks.subtasks', 
            'sections.tasks.blockingTasks', 
            'sections.tasks.blockedTasks', 
            'sections.tasks.comments', 
            'sections.tasks.taskTags'
        ]);
    }

    public function getDepartmentById(int $id): ?Department
    {
        $department = Department::where('id', $id)->first();
        if(!$department){
            throw new ModelNotFoundException('Departement non trouvé');
        }
        return $department;
    }

    public function getEmployeeById(int $id): ?Employee
    {
        $employee = Employee::where('id', $id)->first();
        if(!$employee){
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
        $planning->delete();
        return true;
    }
}