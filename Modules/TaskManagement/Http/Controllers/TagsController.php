<?php

namespace Modules\TaskManagement\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\TaskManagement\Services\TagService;
use Modules\ProductManagement\Http\Requests\Tag\StoreTagRequest;
use Modules\ProductManagement\Http\Requests\Tag\UpdateTagRequest;
use Modules\ProductManagement\Transformers\TagResource;
use Modules\TaskManagement\Entities\TaskTag;
use Modules\TaskManagement\Transformers\TaskTagResource;

class TagsController extends Controller
{
    public function __construct(
        private TagService $tagService
    ) {}

    /**
     * @group Administration - Tags
     *
     * Obtenir tous les tags
     *
     * Récupère la liste paginée des tags avec une recherche optionnelle par titre et une personnalisation de la pagination.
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
        $tags = $this->tagService->getAllTags(request());
        return successResponse('Liste des tags', TaskTagResource::collection($tags));
    }

    /**
     * @group Administration - Tags
     *
     * Créer un tag
     *
     * Crée un tag avec les données fournies dans la requête.
     *
     * @authenticated
     * @bodyParam name string required Le nom du tag. Example: Tag test
     * @response 201 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tag test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function store(StoreTagRequest $request)
    {
        $tag = $this->tagService->createTag($request->validated());
        return createdResponse('Tag créé avec succès', $tag);
    }

    /**
     * @group Administration - Tags
     *
     * Obtenir un tag
     *
     * Récupère un tag par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid du tag. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tag test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function show(TaskTag $tag)
    {
        $tag = $this->tagService->getTagById($tag->id);
        return successResponse('Tag récupéré avec succès', new TagResource($tag));
    }

    /**
     * @group Administration - Tags
     *
     * Mettre à jour un tag
     *
     * Met à jour un tag par son uuid avec les données fournies.
     *
     * @authenticated
     * @bodyParam name string required Le nom du tag. Example: Tag test
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tag test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function update(UpdateTagRequest $request, TaskTag $tag)
    {
        $tag = $this->tagService->updateTag($tag, $request->validated());
        return successResponse('Tag mis à jour avec succès', new TagResource($tag));
    }

    /**
     * @group Administration - Tags
     *
     * Supprimer un tag
     *
     * Supprime un tag par son uuid.
     *
     * @authenticated
     * @queryParam uuid le uuid du tag. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Tag test",
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function destroy(TaskTag $tag)
    {
        $this->tagService->deleteTag($tag);
        return successResponse('Tag supprimé avec succès');
    }
    
}
