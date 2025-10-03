<?php

namespace Modules\ArchivingManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ArchivingManagement\Entities\File;
use Modules\ArchivingManagement\Entities\Folder;
use Modules\ArchivingManagement\Services\FileService;
use Modules\ArchivingManagement\Transformers\FileListResource;
use Modules\ArchivingManagement\Http\Requests\StoreFileRequest;
use Modules\ArchivingManagement\Http\Requests\UpdateFileRequest;
use Modules\ArchivingManagement\Transformers\FileDetailResource;
use Modules\ArchivingManagement\Http\Requests\UploadFilesRequest;
use Modules\ArchivingManagement\Http\Requests\UploadStructureRequest;

class FileController extends Controller
{
    public function __construct(protected FileService $file_service) {}

    /**
     * @group Administration - Fichiers
     *
     * Obtenir tous les fichiers
     *
     * Récupère la liste paginée des fichiers avec une recherche optionnelle par titre et une personnalisation de la pagination.
     * L'endpoint prend en compte les paramètres de recherche et de tri définis dans le repository.
     *
     * @authenticated
     * @queryParam folder_uuid uuid The ID of the parent folder. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": [
     *         {"id": 1, "name": "Root", ...},
     *         ...
     *     ]
     * }
     */
    public function index(Request $request)
    {
        $files = $this->file_service->getAll($request);
        return successResponse('Liste des fichiers', FileListResource::collection($files));
    }

    /**
     * @group Administration - Fichiers
     *
     * Obtenir un fichier
     *
     * Récupère un fichier avec l'ID fourni.
     *
     * @authenticated
     * @urlParam file : uuid L'uuid du fichier à récupérer. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Root",
     *         "parent_id": 1,
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function show(File $file)
    {
        $file = $this->file_service->findById($file->id);
        return successResponse('Fichier récupéré avec succès', new FileDetailResource($file));
    }

    /**
     * @group Administration - Fichiers
     *
     * Mettre à jour un fichier
     *
     * Met à jour un fichier avec les données fournies dans la requête.
     *
     * @authenticated
     * @urlParam file : uuid L'uuid du fichier à mettre à jour. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam name string required Le nom du fichier. Example: Fichier test
     * @bodyParam folder_uuid nullable le uuid du dossier, optionnel. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Root",
     *         "parent_id": 1,
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function update(File $file, UpdateFileRequest $request)
    {
        $file = $this->file_service->updateFile($file, $request->validated());
        return successResponse('Fichier mis à jour avec succès', new FileListResource($file));
    }

    /**
     * @group Administration - Fichiers
     *
     * Supprimer un fichier
     *
     * Supprime un fichier avec l'ID fourni.
     *
     * @authenticated
     * @urlParam file : uuid L'uuid du fichier à supprimer. Example: "550e8400-e29b-41d4-a716-446655440000"
     * @response 200 scenario=success {
     *     "data": {
     *         "id": 1,
     *         "name": "Root",
     *         "parent_id": 1,
     *         "created_at": "2025-08-12T09:00:00Z",
     *         "updated_at": "2025-08-12T09:00:00Z"
     *     }
     * }
     */
    public function destroy(File $file)
    {
        $this->file_service->deleteFile($file);
        return successResponse('Fichier supprimé avec succès');
    }

    /**
     * Uploader un ou plusieurs fichiers dans un dossier
     *
     * Cet endpoint accepte un tableau de fichiers et les enregistre
     * dans le dossier spécifié.
     *
     * @authenticated
     * @urlParam folder string required L'UUID du dossier parent. Example: "uuid-du-dossier"
     * @bodyParam files file[] required Un tableau de fichiers à uploader.
     *
     * @response 201 { "success": true, "message": "Fichiers uploadés avec succès", "data": [...] }
     * @response 422 { "message": "Erreur de validation." }
     */
    public function uploadFiles(Folder $folder, UploadFilesRequest $request)
    {
        $uploadedFiles = $this->file_service->storeMultipleFiles($folder, $request->validated());
        return createdResponse(
            'Fichiers uploadés avec succès', 
            FileListResource::collection($uploadedFiles)
        );
    }

    /**
     * @group Administration - Fichiers
     * Uploader une structure de fichiers et/ou dossiers
     *
     * Cet endpoint intelligent accepte une liste de fichiers. 
     * Si les fichiers ont un chemin relatif (upload de dossier), il recrée
     * l'arborescence sur le serveur. S'ils n'en ont pas, il les place
     * directement dans le dossier parent.
     *
     * @authenticated
     * @urlParam folder string required L'UUID du dossier parent où la structure sera créée.
     * @bodyParam files file[] required Un tableau de fichiers.
     *
     * @response 201 { "success": true, "message": "Structure uploadée avec succès." }
     */
    public function uploadStructure(UploadStructureRequest $request, Folder $folder)
    {
        $validated = $request->validated();
        
        // 2. On passe le dossier parent et la liste des fichiers au service
        $this->file_service->handleUploadedStructure(
            $folder,
            $validated['files'] 
        );

        return createdResponse('Structure uploadée avec succès');
    }


}
