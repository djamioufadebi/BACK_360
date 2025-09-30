<?php

namespace Modules\ArchivingManagement\Services;

use Modules\ArchivingManagement\Repositories\Contracts\FileRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Modules\ArchivingManagement\Entities\File;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FileService 
{
    public function __construct(protected FileRepositoryInterface $file_repository) {}
    

    public function all(Request $request): AnonymousResourceCollection
    {
        return $this->file_repository->all($request);
    }

    public function storeFile(int $folderId, UploadedFile $uploadedFile): File
    {
        return $this->file_repository->storeFile($folderId, $uploadedFile);
    }

    public function updateFile(File $file, array $data): File
    {
        return $this->file_repository->updateFile($file, $data);
    }

    public function deleteFile(File $file): bool
    {
        return $this->file_repository->deleteFile($file);
    }

    public function findById(int $id): ?File
    {
        return $this->file_repository->findById($id);
    }

    public function findByUuid(string $uuid): ?File
    {
        return $this->file_repository->findByUuid($uuid);
    }


}