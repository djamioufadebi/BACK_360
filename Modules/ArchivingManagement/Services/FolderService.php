<?php

namespace Modules\ArchivingManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Modules\ArchivingManagement\Entities\Folder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ArchivingManagement\Repositories\Contracts\FolderRepositoryInterface;

class FolderService 
{
    
    public function all(Request $request): AnonymousResourceCollection
    {
        return $this->folder_repository->all($request);
    }

    public function __construct(protected FolderRepositoryInterface $folder_repository) {}

    public function createFolder(array $data): Folder
    {
        return $this->folder_repository->create($data);
    }

    public function uploadArchive(int $folderId, UploadedFile $uploadedFile)
    {
        
        $file = $this->folder_repository->uploadFolder($folderId, $uploadedFile);

        return $file;
    }

    public function updateFolder(Folder $folder, array $data): Folder
    {
        return $this->folder_repository->update($folder, $data);
    }

    public function deleteFolder(Folder $folder): bool
    {
        return $this->folder_repository->delete($folder);
    }

    public function getFolderById(int $id): ?Folder
    {
        return $this->folder_repository->findById($id);
    }

    public function getFolderByUuid(string $uuid): ?Folder
    {
        return $this->folder_repository->findByUuid($uuid);
    }

}