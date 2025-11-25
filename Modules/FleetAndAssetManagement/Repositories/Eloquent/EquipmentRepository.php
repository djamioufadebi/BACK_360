<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\FleetAndAssetManagement\Entities\Equipment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\FleetAndAssetManagement\Enums\EquipmentStatus;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\EquipmentResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\EquipmentRepositoryInterface;

class EquipmentRepository implements EquipmentRepositoryInterface
{

    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Equipment::with(['equipmentType',
         'assignments', 'movements', 'documents', 
         'logbookEntries', 'anomalies', 'currentHolder', 
         'maintenanceJobs', 'maintenancePlans', 'site']);

        $searchable = [
            'name',
            'brand',
            'model',
            'serial_number',
            'status',
            'is_active'
        ];

        $query->orderByDesc('created_at');
        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $equipments = $this->applyDynamicPagination($q, $request, $searchable);

        return EquipmentResource::collection($equipments);
    }

    public function findById(int $id): ?Equipment
    {
        $equipment = Equipment::with([
            'equipmentType',
            'assignments',
            'movements',
            'documents',
            'logbookEntries',
            'anomalies',
            'currentHolder',
            'maintenanceJobs',
            'maintenancePlans',
            'creator',
            'editor',
            'site'
        ])->find($id);

        if (!$equipment) {
            throw new ModelNotFoundException('Equipement non trouvé');
        }
        return $equipment;
    }

    public function findByUuid(string $uuid): ?Equipment
    {
        $equipment = Equipment::with([
            'equipmentType',
            'assignments',
            'movements',
            'documents',
            'logbookEntries',
            'anomalies',
            'currentHolder',
            'maintenanceJobs',
            'maintenancePlans',
            'creator',
            'editor',
            'site'
        ])->where('uuid', $uuid)->first();

        if (!$equipment) {
            throw new ModelNotFoundException('Equipement non trouvé');
        }
        return $equipment;
    }

    public function create(array $data): Equipment
    {
        $equipment = Equipment::create($data);
        return $equipment->refresh('site');
    }

    public function update(Equipment $equipment, array $data): Equipment
    {
        $equipment->update($data);
        return $equipment->refresh();
    }

    public function delete(Equipment $equipment): bool
    {
        return (bool) $equipment->delete();
    }

    public function getInventorySummary(Request $request): array
    {
        // Statistiques de base
        $total = Equipment::count();
        $active = Equipment::where('is_active', true)->count();
        $inactive = Equipment::where('is_active', false)->count();

        // Par statut opérationnel
        $statusCounts = [
            'available' => Equipment::where('status', EquipmentStatus::AVAILABLE)->count(),
            'in_use' => Equipment::where('status', EquipmentStatus::IN_USE)->count(),
            'reserved' => Equipment::where('status', EquipmentStatus::RESERVED)->count(),
            'in_maintenance' => Equipment::where('status', EquipmentStatus::IN_MAINTENANCE)->count(),
            'out_of_service' => Equipment::where('status', EquipmentStatus::OUT_OF_SERVICE)->count(),
            'rented' => Equipment::where('status', EquipmentStatus::RENTED)->count(),
            'sold' => Equipment::where('status', EquipmentStatus::SOLD)->count(),
            'transferred' => Equipment::where('status', EquipmentStatus::TRANSFERRED)->count(),
            'lost' => Equipment::where('status', EquipmentStatus::LOST)->count(),
            'stolen' => Equipment::where('status', EquipmentStatus::STOLEN)->count(),
            'archived' => Equipment::where('status', EquipmentStatus::ARCHIVED)->count(),
            'in_use' => Equipment::where('status', EquipmentStatus::IN_USE)->count(),
        ];

        // Répartition par type
        $byType = Equipment::selectRaw('equipment_type_id, COUNT(*) as total')
            ->groupBy('equipment_type_id')
            ->pluck('total', 'equipment_type_id');

        // Répartition par site
        $bySite = Equipment::selectRaw('current_site_id, COUNT(*) as total')
            ->groupBy('current_site_id')
            ->pluck('total', 'current_site_id');

        // Équipements actuellement en mouvement (transfert non terminé)
        $inMovement = Equipment::whereHas('movements', function ($q) {
            $q->whereNull('ended_at');
        })->count();

        // Équipements avec documents expirés
        $expiredDocuments = Equipment::whereHas('documents', function ($q) {
            $q->whereNotNull('expires_at')
                ->where('expires_at', '<', now());
        })->count();

        // Équipements avec documents bientôt expirés (30 jours)
        $documentsExpiringSoon = Equipment::whereHas('documents', function ($q) {
            $q->whereNotNull('expires_at')
                ->whereBetween('expires_at', [now(), now()->addDays(30)]);
        })->count();

        // Anomalies ouvertes / critiques
        $anomalies = [
            'open' => Equipment::whereHas('anomalies', fn($q) => $q->where('status', 'open'))->count(),
            'in_progress' => Equipment::whereHas('anomalies', fn($q) => $q->where('status', 'in_progress'))->count(),
            'critical' => Equipment::whereHas('anomalies', fn($q) => $q->where('severity', 'critical')->whereIn('status', ['open', 'in_progress']))->count(),
        ];

        // Dernière activité connue (logbook / mouvements / maintenance)
        $lastActivity = Equipment::select([
            'uuid',
            'name',
            'updated_at'
        ])->orderByDesc('updated_at')->limit(10)->get();

        // Équipements actifs mais jamais utilisés (utile pour inventaire)
        $neverUsed = Equipment::doesntHave('logbookEntries')
            ->where('is_active', true)
            ->count();

        return [
            'global' => [
                'total' => $total,
                'active' => $active,
                'inactive' => $inactive,
            ],

            'status' => $statusCounts,

            'by_type' => $byType,
            'by_site' => $bySite,

            'movement' => [
                'in_movement' => $inMovement,
            ],

            'documents' => [
                'expired' => $expiredDocuments,
                'expiring_soon' => $documentsExpiringSoon,
            ],

            'anomalies' => $anomalies,

            'activity' => [
                'recent_updates' => $lastActivity,
                'never_used' => $neverUsed,
            ]
        ];
    }

}
