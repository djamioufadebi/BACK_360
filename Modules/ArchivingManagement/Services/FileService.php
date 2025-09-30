<?php

namespace Modules\ArchivingManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\ArchivingManagement\Entities\File;
use Illuminate\Database\Eloquent\Collection;   
use Modules\ArchivingManagement\Entities\Folder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ArchivingManagement\Repositories\Eloquent\FileRepository;

class FileService 
{
    public function __construct(protected FileRepository $file_repository) {}
    

    public function getAll(Request $request): AnonymousResourceCollection
    {
        return $this->file_repository->all($request);
    }

    public function storeMultipleFiles(Folder $folder, array $uploadedFiles): Collection
    {

        Log::info($uploadedFiles['files']);
        $createdFiles = new Collection();
        

        return DB::transaction(function () use ($folder, $uploadedFiles, &$createdFiles) {
            foreach ($uploadedFiles['files'] as $uploadedFile) {
                $createdFiles->push(
                    $this->file_repository->storeFile($folder, $uploadedFile)
                );
            }
            return $createdFiles;
        });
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