<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentMovement;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentMovementRepository;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentRepository;

class EquipmentMovementService 
{
    public function __construct(protected EquipmentMovementRepository $movement_repository, protected EquipmentRepository $equipment_repository) {}

    public function getAll(Request $request) : AnonymousResourceCollection
    {
        return $this->movement_repository->all($request);
    }

    public function findById($id) : ?EquipmentMovement
    {
        return $this->movement_repository->findById($id);
    }

    public function findByUuid($uuid) : ?EquipmentMovement
    {
        return $this->movement_repository->findByUuid($uuid);
    }

    public function createMovement($data) : EquipmentMovement
    {
        if (!isset($data['from_site_id'])) {
            $data['from_site_id'] = $this->equipment_repository->findById($data['equipment_id'])->current_site_id;
        }
        return $this->movement_repository->create($data);
    }

    public function updateMovement($id, $data) : EquipmentMovement
    {
        if (!isset($data['from_site_id'])) {
            $data['from_site_id'] = $this->equipment_repository->findById($data['equipment_id'])->current_site_id;
        }
        return $this->movement_repository->update($id, $data);
    }

    public function deleteMovement($id) : bool
    {
        return $this->movement_repository->delete($id);
    }
    
}