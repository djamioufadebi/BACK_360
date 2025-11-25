<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentAssignment;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentAssignmentRepository;

class EquipmentAssignmentService 
{
    public function __construct(protected EquipmentAssignmentRepository $equipment_assignment_repository) {}

    public function getAll(Request $request) : AnonymousResourceCollection
    {
        return $this->equipment_assignment_repository->all($request);
    }

    public function createAssignment(array $data): EquipmentAssignment
    {
        return DB::transaction(function() use ($data) {
            // set assigned_at by default
            $data['assigned_at'] = $data['assigned_at'] ?? now();
            // deduit assignable_type et assignable_id 
            dd($data);
            $assignment = $this->equipment_assignment_repository->create($data);
            // Optionnel : mettre à jour status de l'équipement / current_holder / current_site
            if (!empty($data['assignable_type']) && !empty($data['assignable_id'])) {
                $eq = $assignment->equipment()->first();
                if ($eq) {
                    $eq->current_site_id = ($data['assignable_type'] === 'site') ? $data['assignable_id'] : $eq->current_site_id;
                    if ($data['assignable_type'] === 'employee') {
                        $eq->current_holder_id = $data['assignable_id'];
                    }
                    $eq->status = 'assigned';
                    $eq->save();
                }
            }

            return $assignment;
        });
    }

    public function updateAssignment(EquipmentAssignment $assignment, array $data): EquipmentAssignment
    {
        return DB::transaction(function() use ($assignment, $data) {
            $assignment = $this->equipment_assignment_repository->update($assignment, $data);
            return $assignment;
        });
    }

    public function deleteAssignment(EquipmentAssignment $assignment): bool
    {
        return $this->equipment_assignment_repository->delete($assignment);
    }

    public function findByUuid(string $uuid): ?EquipmentAssignment
    {
        return $this->equipment_assignment_repository->findByUuid($uuid);
    }
}