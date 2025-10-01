<?php

namespace Modules\ArchivingManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Helpers\FileUploaderHelper;
use Modules\ArchivingManagement\Entities\File;
use Modules\ArchivingManagement\Entities\Folder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ArchivingManagement\Transformers\FolderListResource;
use Modules\ArchivingManagement\Repositories\Contracts\FileRepositoryInterface;
use Modules\ArchivingManagement\Repositories\Contracts\FolderRepositoryInterface;

class FolderRepository implements FolderRepositoryInterface
{

    public function all(Request $request): AnonymousResourceCollection
    {
        //recuperer les dossiers dont le parent_id est null avec leurs enfants et leurs fichiers
        $folders = Folder::query()
            ->where('parent_id', null)
            ->with(['childrenRecursive.parent',  'childrenRecursive.children', 'files', 'creator', 'editor'])
            ->orderBy('created_at', 'desc')
            ->get();

        return FolderListResource::collection($folders);
    }

    public function findOrCreatePath(Folder $root, string $path): Folder
    {
        $currentFolder = $root;

        // Si le chemin est "." (racine) ou vide, on reste dans le dossier de base.
        if ($path === '.' || empty($path)) {
            return $currentFolder;
        }

        $pathParts = explode('/', $path);

        foreach ($pathParts as $part) {
            // Cherche si le sous-dossier existe déjà dans le dossier courant
            $childFolder = $currentFolder->children()->where('name', $part)->first();

            if ($childFolder) {
                // Si oui, on "descend" dans ce dossier pour la prochaine itération
                $currentFolder = $childFolder;
            } else {
                // Si non, on le crée...
                $newFolder = $this->create([
                    'name' => $part,
                    'parent_id' => $currentFolder->id,
                    'department_id' => $currentFolder->department_id, // Hérite du département du parent
                    'created_by' => auth()->id(),
                ]);
                // ...et on "descend" dans le dossier qu'on vient de créer.
                $currentFolder = $newFolder;
            }
        }

        return $currentFolder; // Retourne le dossier de destination final
    }

    // public function findOrCreatePath(Folder $parentFolder, string $path): Folder
    // {
    //     $folders = explode('/', $path);
    //     $currentFolder = $parentFolder;
    //     foreach ($folders as $folderName) {
    //         $currentFolder = $currentFolder->children()->firstOrCreate([
    //             'name' => $folderName,
    //         ]);
    //     }
    //     return $currentFolder;
    // }
    
    public function getFolderById($id): Folder
    {
        $folder = Folder::find($id);
        if (! $folder) {
            throw new ModelNotFoundException('Dossier non trouvé.');
        }
        return $folder->load(['childrenRecursive.parent', 'childrenRecursive.children', 'files']);
    }

    public function getFolderByUuid($uuid): Folder
    {
        $folder = Folder::where('uuid', $uuid)->first();
        if (! $folder) {
            throw new ModelNotFoundException('Dossier non trouvé.');
        }
        return $folder->load(['parent', 'children', 'files']);
    }

    public function uploadFolder(int $folderId, UploadedFile $uploadedFile): ?File
    {
        $folder = $this->getFolderById($folderId);
        $filePath = FileUploaderHelper::uploadFile($uploadedFile, 'archiving_folder');

        $extension = $uploadedFile->getClientOriginalExtension();

        $file = File::create([
            'department_id' => $folder->department_id,
            'folder_id' => $folderId,
            'uploaded_by' => auth()->user()->target->id,
            'original_name' => $uploadedFile->getClientOriginalName(),
            'storage_path' => $filePath,
            'size_bytes' => $uploadedFile->getSize(),
            'mime_type' => $uploadedFile->getClientMimeType(),
            'archived_at' => now(),
            'is_archived' => true, 
        ]);

        return $file;
    }

    public function findById(int $id): ?Folder
    {
        return Folder::find($id)->load(['childrenRecursive',  'parent', 'files']);
    }

    public function findByUuid(string $uuid): ?Folder
    {
        return Folder::where('uuid', $uuid)->firstOrFail()->load(['childrenRecursive', 'parent', 'files']);
    }

    public function create(array $data): Folder
    {
        return Folder::create($data);
    }

    public function update(Folder $folder, array $data): Folder
    {
        $folder->update($data);
        return $folder;
    }

    public function deleteFile(File $file): bool
    {
        return $file->delete();
    }

    public function delete(Folder $folder): bool
    {
        $folder->delete();
        $folder->files()->delete();
        return true;
    }




}