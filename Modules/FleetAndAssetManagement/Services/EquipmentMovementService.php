<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentMovement;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentRepository;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentMovementRepository;

class EquipmentMovementService
{
    public function __construct(protected EquipmentMovementRepository $movement_repository, protected EquipmentRepository $equipment_repository) {}

    public function getAll(Request $request): AnonymousResourceCollection
    {
        return $this->movement_repository->all($request);
    }

    public function findById($id): ?EquipmentMovement
    {
        return $this->movement_repository->findById($id);
    }

    public function findByUuid($uuid): ?EquipmentMovement
    {
        return $this->movement_repository->findByUuid($uuid);
    }

    public function createMovement(array $data): EquipmentMovement
    {
        return DB::transaction(function () use ($data) {

            //vérifier existence équipement
            $equipment = $this->equipment_repository->findById($data['equipment_id']);

            // si from_site_id non fourni on prend l'actuel
            $fromSiteId = $data['from_site_id'] ?? $equipment->current_site_id ?? null;
            $data['from_site_id'] = $fromSiteId;

            // vérifier cohérence (si equipment->current_site_id connu)
            if (!is_null($equipment->current_site_id) && !is_null($fromSiteId) && $equipment->current_site_id != $fromSiteId) {
                throw ValidationException::withMessages([
                    'from_site_id' => ["Le site de départ fourni ne correspond pas au site courant de l'équipement."]
                ]);
            }

            // started_at par défaut
            $data['started_at'] = $data['started_at'] ?? now();

            // créer le mouvement
            $movement = $this->movement_repository->create($data);

            // mettre à jour l'équipement : le site actuel devient to_site (si fourni), status => in_transit
            if (!empty($data['to_site_id'])) {
                $equipment->current_site_id = $data['to_site_id'];
            }
            $equipment->status = 'in_transit';
            $equipment->save();

            return $movement;
        });
    }

    public function updateMovement(EquipmentMovement $movement, array $data): EquipmentMovement
    {
        return DB::transaction(function () use ($movement, $data) {

            // récupérer le mouvement (par id ou uuid selon repository)
            $movement = is_object($movement)
                ? $movement
                : $this->movement_repository->findById($movement->id);
            // si from_site_id absent, on le déduit depuis l'équipement comme avant
            if (!isset($data['from_site_id'])) {
                $equipment = $this->equipment_repository->findById($movement->equipment_id);
                $data['from_site_id'] = $equipment?->current_site_id ?? $movement->from_site_id;
            }

            $movement = $this->movement_repository->update($movement, $data);

            // Si on reçoit ended_at dans la mise à jour -> finaliser le mouvement
            if (!empty($data['ended_at'])) {
                $equipment = $this->equipment_repository->findById($movement->equipment_id);
                if ($equipment) {
                    // on met le site courant au to_site du mouvement
                    if (!empty($movement->to_site_id)) {
                        $equipment->current_site_id = $movement->to_site_id;
                    }
                    // si desired, mettre status à available ou autre selon purpose
                    $equipment->status = 'available';
                    $equipment->save();
                }
            }

            return $movement;
        });
    }

    // public function createMovement($data) : EquipmentMovement
    // {
    //     if (!isset($data['from_site_id'])) {
    //         $data['from_site_id'] = $this->equipment_repository->findById($data['equipment_id'])->current_site_id;
    //     }
    //     return $this->movement_repository->create($data);
    // }


    public function deleteMovement($id): bool
    {
        return $this->movement_repository->delete($id);
    }
}
