<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\SparePart;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\SparePartRepository;

class SparePartService 
{
    public function __construct(protected SparePartRepository $spare_part_repository) {}

    public function getAllSparePart(Request $request) : AnonymousResourceCollection
    { 
        return $this->spare_part_repository->all($request); 
    }


    public function findByUuid(string $uuid) : ?SparePart
    {
         return $this->spare_part_repository->findByUuid($uuid); 
    }

    public function findById(int $id) : ?SparePart
    {
         return $this->spare_part_repository->findById($id); 
    }
    public function createSparePart(array $data) : SparePart
    { 
        return $this->spare_part_repository->create($data);
    }
    
    public function updateSparePart(SparePart $spare_part, array $data) : SparePart
    { 
        return $this->spare_part_repository->update($spare_part, $data); 
    }

    public function deleteSparePart(SparePart $spare_part) : bool
    { 
        return $this->spare_part_repository->delete($spare_part); 
    }
}