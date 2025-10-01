<?php

namespace Modules\ArchivingManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Helpers\FileUploaderHelper;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;
use Modules\ArchivingManagement\Entities\File;
use Modules\ArchivingManagement\Entities\Folder;
use Modules\FileManagement\Services\DocumentService;
use Modules\ArchivingManagement\Transformers\FileListResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ArchivingManagement\Repositories\Eloquent\FolderRepository;
use Modules\ArchivingManagement\Repositories\Contracts\FileRepositoryInterface;

class FileRepository implements FileRepositoryInterface
{
    public function __construct(protected FolderRepository $folder_respository, protected DocumentService $document_service) {}

    public function getDepartmentFiles(int $departmentId, int $folderId)
    {
        return File::where('department', $departmentId)
            ->where('folder_id', $folderId)
            ->get();
    }

    /**
     * @param int $folderId
     * @param array $uploadedFiles
     * @return Collection
     */
    public function storeFile(Folder $folder, UploadedFile $uploadedFile): File
    {
        Log::info($uploadedFile);
        // 1. Uploader le fichier physique
        $filePath = FileUploaderHelper::uploadFile($uploadedFile, 'archiving_folder');

        // 2. Créer l'enregistrement en base de données
        return File::create([
            'department_id' => $folder->department_id,
            'folder_id' => $folder->id,
            'uploaded_by' => auth()->id(),
            // On utilise le nom de fichier fourni, ou le nom original complet s'il n'y en a pas
            'original_name' => $fileName ?? $uploadedFile->getClientOriginalName(),
            //'original_name' => $uploadedFile->getClientOriginalName(),
            'storage_path' => $filePath,
            'size_bytes' => $uploadedFile->getSize(),
            'mime_type' => $uploadedFile->getClientMimeType(),
            'archived_at' => now(),
            'is_archived' => true, 
        ]);
    }


    public function updateFile(File $file, array $data): File
    {
        $file->update($data);
        return $file;
    }

    public function deleteFile(File $file): bool
    {
        return $file->delete();
    }

    public function all(Request $request): AnonymousResourceCollection
    {
        //Recupérer la liste des fichiers et les trier par date d'archivage et en fonction de l'utilisateur connecté et propriétaire du dossier
        $files = File::query()
            ->when($request->has('folder_id'), fn($query) => $query->where('folder_id', $request->folder_id))
            ->with(['folder', 'uploader'])
            ->orderBy('archived_at', 'desc')
            ->get();

        return FileListResource::collection($files);
    }

    public function findById(int $id): ?File
    {
        return File::find($id);
    }

    public function findByUuid(string $uuid): ?File
    {
        return File::where('uuid', $uuid)->firstOrFail();
    }

}