<?php

namespace Modules\AdministrativeManagement\Services;

use Illuminate\Http\UploadedFile;
use Modules\AdministrativeManagement\Repositories\Contracts\FileRepositoryInterface;
use Modules\HRManagement\Entities\Employee;

class FolderService
{
    public function __construct(protected FileRepositoryInterface $file_repository) {}

    public function uploadArchive(int $folderId, UploadedFile $uploadedFile)
    {
        
        $file = $this->file_repository->storeFile($folderId, $uploadedFile);

        return $file;
    }
}
