<?php

namespace Modules\ArchivingManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ArchivingManagement\Entities\Folder;
use Modules\ArchivingManagement\Services\FolderService;
use Modules\ArchivingManagement\Transformers\FolderResource;
use Modules\ArchivingManagement\Transformers\FolderListResource;
use Modules\ArchivingManagement\Http\Requests\StoreFolderRequest;
use Modules\ArchivingManagement\Http\Requests\UpdateFolderRequest;

class FolderController extends Controller
{

    public function __construct(protected FolderService $folder_service) {}
    
    /**
     * @group Administration - Dossiers
     *
     * Obtenir tous les dossiers
     *
     * Récupère la liste paginée des dossiers avec une recherche optionnelle par titre et une personnalisation de la pagination.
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
    public function index(Request $request)
    {
        $folders = $this->folder_service->all($request);
        return successResponse('Liste des dossiers', FolderListResource::collection($folders));
    }

    /**
     * @group Administration - Dossiers
     *
     * Créer un dossier
     *
     * Crée un dossier avec les données fournies dans la requête.
     *
     * @authenticated
     * @bodyParam name string required Le nom du dossier. Example: Dossier test
     * @bodyParam parent_uuid nullable le uuid du dossier parent, optionnel. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam department_uuid nullable le uuid du département, optionnel. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 201 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Dossier test",
     *         "parent_id": 1,
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function store(StoreFolderRequest $request)
    {
        $folder = $this->folder_service->createFolder($request->validated());
        return createdResponse('Dossier créé avec succès', new FolderListResource($folder));
    }

    /**
     * @group Administration - Dossiers
     *
     * Mettre à jour un dossier
     *
     * Met à jour un dossier avec les données fournies dans la requête.
     *
     * @authenticated
     * @bodyParam name string required Le nom du dossier. Example: Dossier test
     * @bodyParam parent_uuid nullable le uuid du dossier parent, optionnel. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam department_uuid nullable le uuid du département, optionnel. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Dossier test",
     *         "parent_id": 1,
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function update(Folder $folder, UpdateFolderRequest $request)
    {
        $folder = $this->folder_service->updateFolder($folder, $request->validated());
        return successResponse('Dossier mis à jour avec succès', new FolderListResource($folder));
    }

    /**
     * @group Administration - Dossiers
     *
     * Obtenir un dossier
     *
     * Récupère un dossier avec l'ID fourni.
     *
     * @authenticated
     * @urlParam folder : uuid L'uuid du dossier à récupérer. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Dossier test",
     *         "parent_id": 1,
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function show(Folder $folder)
    {
        $folder = $this->folder_service->getFolderById($folder->id);
        $folder->loadMissing(['childrenRecursive', 'parent', 'files']);
        return successResponse('Dossier récupéré avec succès', new FolderResource($folder));
    }

    /**
     * @group Administration - Dossiers
     *
     * Supprimer un dossier
     *
     * Supprime un dossier avec l'ID fourni.
     *
     * @authenticated
     * @urlParam folder : uuid L'uuid du dossier à supprimer. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Dossier test",
     *         "parent_id": 1,
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function destroy(Folder $folder)
    {
        $this->folder_service->deleteFolder($folder);
        return successResponse('Dossier supprimé avec succès');
    }
    
}
