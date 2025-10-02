<?php

namespace Modules\TaskManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\TaskManagement\Entities\Comment;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Transformers\CommentListResource;
use Modules\TaskManagement\Http\Requests\StoreCommentRequest;
use Modules\TaskManagement\Http\Requests\UpdateCommentRequest;
use Modules\TaskManagement\Services\TaskCommentService;
use Modules\TaskManagement\Transformers\CommentResource;

class TaskCommentController extends Controller
{
    public function __construct(
        private TaskCommentService $commentService
    ) {}

    /**
     * @group Administration - Commentaires
     *
     * Obtenir tous les commentaires
     *
     * Récupère la liste paginée des commentaires avec une recherche optionnelle par titre et une personnalisation de la pagination.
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
    public function index()
    {
        $comments = $this->commentService->getAllComments(request());
        return successResponse('Liste des commentaires', CommentListResource::collection($comments));
    }

    /**
     * @group Administration - Commentaires
     *
     * Créer un commentaire
     *
     * Crée un nouveau commentaire avec les données fournies.
     *
     * @authenticated
     * @bodyParam content string required Le contenu du commentaire. Example: "Contenu du commentaire"
     * @response 201 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "content": "Contenu du commentaire",
     *         ...
     *     }
     * }
     */
    public function store(StoreCommentRequest $request, Task $task)
    {
        $comment = $this->commentService->createComment($task, $request->validated());
        return createdResponse('Commentaire créé avec succès', new CommentResource($comment));
    }

    // /**
    //  * @group Administration - Commentaires
    //  *
    //  * Obtenir un commentaire
    //  *
    //  * Récupère un commentaire par son uuid.
    //  *
    //  * @authenticated
    //  * @queryParam uuid le uuid du commentaire. Example: "550e8400-e29b-41d4-a716-446655440000"
    //  * @response 200 scenario=success {
    //  *     "data": {
    //  *         "id": 1,
    //  *         "content": "Contenu du commentaire",
    //  *         ...
    //  *     }
    //  * }
    //  */
    // public function show(Comment $comment)
    // {
    //     $comment = $this->commentService->getCommentById($comment->id);
    //     return successResponse('Commentaire récupéré avec succès', new CommentResource($comment));
    // }

    /**
     * @group Administration - Commentaires
     *
     * Mettre à jour un commentaire
     *
     * Met à jour un commentaire par son uuid avec les données fournies.
     *
     * @authenticated
     * @bodyParam content string required Le contenu du commentaire. Example: "Contenu du commentaire"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "content": "Contenu du commentaire",
     *         ...
     *     }
     * }
     */
    public function update(UpdateCommentRequest $request, Task $task, Comment $comment)
    {
        $comment = $this->commentService->updateComment($task, $comment, $request->validated());
        return successResponse('Commentaire mis à jour avec succès', new CommentResource($comment));
    }

    /**
     * @group Administration - Commentaires
     *
     * Supprimer un commentaire
     *
     * Supprime un commentaire par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid du commentaire. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "content": "Contenu du commentaire",
     *         ...
     *     }
     * }
     */
    public function destroy(Task $task, Comment $comment)
    {
        $this->commentService->deleteComment($task, $comment);
        return successResponse('Commentaire supprimé avec succès');
    }
}
