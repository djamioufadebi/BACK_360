<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Illuminate\Http\UploadedFile;
use Modules\AdministrativeManagement\Entities\File;

interface FileRepositoryInterface
{
    public function getDepartmentFiles(int $departmentId, int $folderId);
    public function storeFile(int $folderId, UploadedFile $uploadedFile): File;
    public function findById(int $fileId): ?File;
    public function deleteFile(File $file): bool;
}