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
            ->with(['childrenRecursive.parent',  'childrenRecursive.children', 'files'])
            ->get();

        return FolderListResource::collection($folders);
    }
    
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