<?php

namespace Modules\ArchivingManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Helpers\FileUploaderHelper;
use Modules\ArchivingManagement\Entities\File;
use Modules\ArchivingManagement\Transformers\FileListResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ArchivingManagement\Repositories\Eloquent\FolderRepository;
use Modules\ArchivingManagement\Repositories\Contracts\FileRepositoryInterface;

class FileRepository implements FileRepositoryInterface
{
    
    public function __construct(protected FolderRepository $folder_respository) {}

    public function getDepartmentFiles(int $departmentId, int $folderId)
    {
        return File::where('department', $departmentId)
            ->where('folder_id', $folderId)
            ->get();
    }

    public function storeFile(int $folderId, UploadedFile $uploadedFile): File
    {
        $folder = $this->folder_respository->getFolderById($folderId);
        $departmentId = $folder->department_id;

        $filePath = FileUploaderHelper::uploadFile($uploadedFile, 'archiving_folder');

        $extension = $uploadedFile->getClientOriginalExtension();

        $file = File::create([
            'department_id' => $departmentId,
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

    public function updateFile(File $file, array $data): File
    {
        $file->update($data);
        return $file;
    }

    public function deleteFile(File $file): bool
    {
        return $file->delete();
    }


    public function all(Request $request): AnonymousResourceCollection
    {
        $files = File::query()
            ->when($request->has('folder_id'), fn($query) => $query->where('folder_id', $request->folder_id))
            ->with(['folder'])
            ->get();

        return FileListResource::collection($files);
    }

    public function findById(int $id): ?File
    {
        return File::find($id);
    }

    public function findByUuid(string $uuid): ?File
    {
        return File::where('uuid', $uuid)->firstOrFail();
    }

}