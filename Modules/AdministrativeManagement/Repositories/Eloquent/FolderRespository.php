<?php

namespace Modules\AdministrativeManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\AdministrativeManagement\Entities\Folder;

class FolderRespository 
{
    public function getFolderById($id): Folder
    {
        $folder = Folder::find($id);
        if (! $folder) {
            throw new ModelNotFoundException('Dossier non trouvé.');
        }
        return $folder;
    }

    public function getFolderByUuid($uuid): Folder
    {
        $folder = Folder::where('uuid', $uuid)->first();
        if (! $folder) {
            throw new ModelNotFoundException('Dossier non trouvé.');
        }
        return $folder;
    }

}