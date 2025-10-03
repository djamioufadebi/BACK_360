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
use Modules\ArchivingManagement\Repositories\Eloquent\FolderRepository;

class FileService 
{
    public function __construct(protected FileRepository $file_repository, protected FolderRepository $folder_repository) {}
    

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

    public function handleUploadedStructure(Folder $parentFolder, array $uploadedFiles): void
    {
        DB::transaction(function () use ($parentFolder, $uploadedFiles) {
            foreach ($uploadedFiles as $uploadedFile) {
                // Le "nom" envoyé par le navigateur est le chemin relatif du fichier
                // Ex: "Rapports Q3/Annexes/graphique.png"
                $relativePath = $uploadedFile->getClientOriginalName();

                // On sépare le chemin du dossier du nom final du fichier
                $folderPath = pathinfo($relativePath, PATHINFO_DIRNAME);
                $fileName = pathinfo($relativePath, PATHINFO_BASENAME);

                // On demande au FolderRepository de trouver ou créer l'arborescence
                // et de nous retourner le dossier de destination final.
                $destinationFolder = $this->folder_repository->findOrCreatePath($parentFolder, $folderPath);

                // On demande au FileRepository de stocker le fichier dans ce dossier.
                $this->file_repository->storeFile($destinationFolder, $uploadedFile, $fileName);
            }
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