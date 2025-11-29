<?php

namespace Modules\FleetAndAssetManagement\Services;

use App\Exceptions\BusinessRuleException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\HRManagement\Entities\Employee;
use Modules\FleetAndAssetManagement\Entities\Site;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentAssignment;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentAssignmentRepository;

class EquipmentAssignmentService
{
    public function __construct(protected EquipmentAssignmentRepository $equipment_assignment_repository) {}

    public function getAll(Request $request): AnonymousResourceCollection
    {
        return $this->equipment_assignment_repository->all($request);
    }

    public function createAssignment(array $data): EquipmentAssignment
    {
        return DB::transaction(function () use ($data) {

            // 1 — Déterminer automatiquement assignable_type + assignable_id
            if (!empty($data['employee_id']) && !empty($data['site_id'])) {
                throw new BusinessRuleException("Vous ne pouvez pas affecter à un employé ET à un site en même temps.");
            }

            if (!empty($data['employee_id'])) {
                $data['assignable_type'] = Employee::class;
                $data['assignable_id'] = $data['employee_id'];
            } elseif (!empty($data['site_id'])) {
                $data['assignable_type'] = Site::class;
                $data['assignable_id'] = $data['site_id'];
            } else {
                throw new BusinessRuleException("Veuillez fournir soit employé soit site.");
            }

            // Définir la date d’affectation par défaut
            $data['assigned_at'] = $data['assigned_at'] ?? now();

            // Création de l’affectation
            $assignment = $this->equipment_assignment_repository->create($data);

            // Mise à jour automatique de l’équipement
            $equipment = $assignment->equipment;

            if ($equipment) {
                if (!empty($data['employee_id'])) {
                    $equipment->current_holder_id = $data['employee_id'];
                }

                if (!empty($data['site_id'])) {
                    $equipment->current_site_id = $data['site_id'];
                }

                $equipment->status = 'assigned';
                $equipment->save();
            }

            return $assignment;
        });
    }


    public function updateAssignment(EquipmentAssignment $assignment, array $data): EquipmentAssignment
    {
        return DB::transaction(function () use ($assignment, $data) {

            $updated = $this->equipment_assignment_repository->update($assignment, $data);

            return $updated->refresh();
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
