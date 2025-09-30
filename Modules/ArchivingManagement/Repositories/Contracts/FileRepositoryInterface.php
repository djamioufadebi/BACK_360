<?php

namespace Modules\ArchivingManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Modules\ArchivingManagement\Entities\File;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface FileRepositoryInterface
{
    public function getDepartmentFiles(int $departmentId, int $folderId);
    public function storeFile(int $folderId, UploadedFile $uploadedFile): File;
    public function updateFile(File $file, array $data): File;
    public function deleteFile(File $file): bool;
    public function findById(int $fileId): ?File;
    public function findByUuid(string $uuid): ?File;
    public function all(Request $request): AnonymousResourceCollection;
}