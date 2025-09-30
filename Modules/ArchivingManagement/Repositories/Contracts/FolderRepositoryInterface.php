<?php

namespace Modules\ArchivingManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ArchivingManagement\Entities\Folder;
use Modules\ArchivingManagement\Entities\File;
use Illuminate\Http\UploadedFile;

interface FolderRepositoryInterface
{
    public function all(Request $request): AnonymousResourceCollection;

    public function findById(int $id): ?Folder;

    public function findByUuid(string $uuid): ?Folder;

    public function create(array $data): Folder;

    public function uploadFolder(int $folderId, UploadedFile $uploadedFile): ?File;

    public function deleteFile(File $file): bool;

    public function update(Folder $folder, array $data): Folder;

    public function delete(Folder $folder): bool;
}