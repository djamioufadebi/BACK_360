<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use App\Helpers\FileUploaderHelper;
use Illuminate\Http\UploadedFile;
use Modules\AdministrativeManagement\Entities\File;

class FileRespository
{

    public function __construct(protected FolderRespository $folder_respository) {}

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
}
