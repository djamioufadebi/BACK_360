<?php

namespace Modules\AbsenceManagement\Services;

use Modules\AbsenceManagement\Entities\AbsenceType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AbsenceManagement\Repositories\Eloquent\AbsenceTypeRepository;

class AbsenceTypeService 
{
    public function __construct(protected AbsenceTypeRepository $absence_type_repository) {}
    
    public function getAll($request):AnonymousResourceCollection      
    { 
        return $this->absence_type_repository->all($request); 
    }

    public function findById(int $id): AbsenceType
    { 
        return $this->absence_type_repository->findById($id); 
    }

    public function findByUuid(string $uuid): AbsenceType
    { 
        return $this->absence_type_repository->findByUuid($uuid); 
    }

    public function createType(array $data): AbsenceType
    { 
        return $this->absence_type_repository->create($data); 
    }

    public function updateType(AbsenceType $type, array $data): AbsenceType
    { 
        return $this->absence_type_repository->update($type, $data); 
    }

    public function deleteType(AbsenceType $type): bool
    { 
        return $this->absence_type_repository->delete($type); 
    }

    public function toggleTypeActive(AbsenceType $type): AbsenceType
    {
       if($type->is_active) {
            $newIsActive = false;
        } else {
            $newIsActive = true;
        }
        $type->update(['is_active' => $newIsActive]);
        return $type;
    }

}