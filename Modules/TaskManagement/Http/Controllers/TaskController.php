<?php

namespace Modules\TaskManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Contracts\Support\Renderable;
use Modules\TaskManagement\Entities\Section;
use Modules\TaskManagement\Services\TaskService;
use Modules\TaskManagement\Transformers\TaskResource;
use Modules\TaskManagement\Transformers\TaskListResource;
use Modules\TaskManagement\Http\Requests\InsertAllRequest;
use Modules\TaskManagement\Http\Requests\StoreTaskRequest;
use Modules\TaskManagement\Http\Requests\UpdateTaskRequest;
use Modules\TaskManagement\Http\Requests\AssigneeTaskRequest;
use Modules\TaskManagement\Transformers\TaskPlanningResource;

class TaskController extends Controller
{
    public function __construct(
        private TaskService $taskService
    ) {}
    /**
     * @group Administration - Tâches
     *
     * Obtenir tous les tâches
     *
     * Récupère la liste paginée des tâches avec une recherche optionnelle par titre et une personnalisation de la pagination.
     * L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.
     *
     * @authenticated
     * @queryParam parent_uuid le uuid du dossier parent. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @queryParam department_uuid le uuid du département. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": [
     *         {"id": 1, "name": "Dossier test", ...},
     *         ...
     *     ]
     * }
     */
    public function index(Request $request,Section $section)
    {
        $tasks = $this->taskService->getAllTask($request, $section);
        return successResponse('Liste des tâches', TaskListResource::collection($tasks));
    }

    /**
     * @group Administration - Tâches
     *
     * Créer une tâche
     *
     * Crée une tâche avec les données fournies dans la requête.
     *
     * @authenticated
     * @bodyParam name string required Le nom de la tâche. Example: Tâche test
     * @response 201 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function store(Section $section, StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask($request->validated(), $section);
        return createdResponse('Tâche créée avec succès', new TaskResource($task));
    }

    /**
     * @group Administration - Tâches
     *
     * Obtenir une tâche
     *
     * Récupère une tâche par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid de la tâche. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function show(Section $section, Task $task)
    {
        $task = $this->taskService->getTaskById($section, $task->id);
        $task->loadMissing('assignees', 'creator', 'editor', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags');
        return successResponse('Tâche récupérée avec succès', new TaskResource($task));
    }

    /**
     * @group Administration - Tâches
     *
     * Mettre à jour une tâche
     *
     * Met à jour une tâche par son uuid avec les données fournies.
     *
     * @authenticated
     * @bodyParam name string required Le nom de la tâche. Example: Tâche test
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function update(Section $section, UpdateTaskRequest $request, Task $task)
    {
        $task = $this->taskService->updateTask($task, $request->validated(), $section);
        return successResponse('Tâche mise à jour avec succès', new TaskResource($task));
    }

    /**
     * @group Administration - Tâches
     *
     * Supprimer une tâche
     *
     * Supprime une tâche par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid de la tâche. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function destroy(Section $section, Task $task)
    {
        $this->taskService->deleteTask($task, $section);
        return successResponse('Tâche supprimée avec succès');
    }


    /**
     * @group Administration - Tâches
     *
     * Marquer une tâche comme terminée
     *
     * Marque une tâche par son uuid comme terminée.
     *
     * @authenticated
     * @queryParam uuid le uuid de la tâche. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function complete(Section $section, Task $task)
    {
        $this->taskService->completeTask($task, $section);
        return successResponse('Tâche marquée comme terminée avec succès');
    }

    /**
     * @group Administration - Tâches
     *
     * Affecter une tâche à un utilisateur
     *
     * Affecte une tâche par son uuid à un utilisateur.
     *
     * @authenticated
     * @queryParam uuid le uuid de la tâche. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function assignees(Section $section, Task $task, AssigneeTaskRequest $request)
    {
        $this->taskService->assigneeTask($task, $request->validated(), $section);
        return successResponse('Tâche affectée avec succès');
    }

    /**
     * @group Administration - Tâches
     *
     * Archiver une tâche
     *
     * Archive une tâche par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid de la tâche. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tâche test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function archive(Section $section, Task $task)
    {
        $this->taskService->archiveTask($task, $section);
        return successResponse('Tâche archivée avec succès');
    }


    /**
     * @group Administration - Tâches
     *
     * Enregistrer Plannings, Sections et Tâches avec assignations
     *
     * Permet d'enregistrer de manière transactionnelle un planning, ses sections et leurs tâches associées,
     * y compris les assignations d'utilisateurs. Si une étape échoue, toutes les modifications sont annulées.
     *
     * @authenticated
     * @bodyParam planning object required Les détails du planning.
     * @bodyParam planning.name string required Le nom du planning.
     * @bodyParam sections array required Tableau de sections.
     * @bodyParam sections.*.name string required Le nom de la section.
     * @bodyParam sections.*.tasks array Tableau de tâches pour la section.
     * @bodyParam sections.*.tasks.*.name string required Le nom de la tâche.
     * @bodyParam sections.*.tasks.*.assignee_uuids array Tableau d'UUIDs d'employés assignés.
     *
     * @response 201 scenario=success {
     * "message": "Planning, sections et tâches insérés avec succès"
     * }
     * @response 422 scenario="Validation failed" {
     * "message": "The given data was invalid.",
     * "errors": {
     * "planning.name": ["Un planning avec ce nom existe déjà."]
     * }
     * }
     * @response 500 scenario="Internal Server Error" {
     * "message": "Une erreur est survenue lors de l'insertion."
     * }
     */
    public function insertAll(InsertAllRequest $request)
    {
        $planning = $this->taskService->insertAll($request->validated());
        return createdResponse('Planning, sections et tâches insérés avec succès', new TaskPlanningResource($planning));
    }


    /**
     * @group Tâches - Utilisateur
     *
     * Obtenir les tâches assignées à l'utilisateur connecté
     *
     * Récupère la liste paginée des tâches où l'utilisateur authentifié est assigné.
     * Inclut toutes les relations nécessaires pour afficher une tâche complète.
     *
     * @authenticated
     * @response 200 scenario="success" {
     * "message": "Mes tâches récupérées avec succès",
     * "data": [
     * {
     * "id": 1,
     * "uuid": "...",
     * "name": "Tâche assignée",
     * "description": "...",
     * "section": { ... },
     * "assignees": [ { "id": 7, "name": "User 7", ... } ],
     * "parent": { ... },
     * "subtasks": [ ... ],
     * "comments": [ ... ],
     * // ... toutes les autres relations chargées
     * }
     * ]
     * }
     * @response 401 scenario="Unauthenticated" {
     * "message": "Unauthenticated."
     * }
     */
    public function myTasks(Request $request)
    {
        $tasks = $this->taskService->myTasks($request); 

        return successResponse('Mes tâches récupérées avec succès', TaskListResource::collection($tasks));
    }



}
