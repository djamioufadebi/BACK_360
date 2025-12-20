<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\FleetAndAssetManagement\Entities\EquipmentEntry;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\EquipmentEntryListResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\EquipmentEntryInterface;

class EquipmentEntryRepository implements EquipmentEntryInterface
{
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = EquipmentEntry::with(['store']);

        $searchable = [
            'store_id', 'reason',
            'rejected_by', 'destination', 'approved_by',
            'status', 'rejection_reason', 'created_by', 
            'rejected_at','approved_at',
            'updated_by'];

        $query->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $stock_exit_requests = $this->applyDynamicPagination($q, $request, $searchable);

        return EquipmentEntryListResource::collection($stock_exit_requests);
    }

    public function findById(int $id): ?EquipmentEntry
    {
        $stock_exit_request = EquipmentEntry::with(['store', 'lines.equipment', 'approver', 'rejectedBy', 'creator', 'editor'])->find($id);
        if (! $stock_exit_request) {
            throw new ModelNotFoundException('Demande de sortie de stock non trouvée');
        }
        return $stock_exit_request;
    }

    public function findByUuid(string $uuid): ?EquipmentEntry
    {
        $stock_exit_request = EquipmentEntry::with([
            'lines.equipment',
            'approver',
            'rejectedBy',
            'store',
            'creator',
            'editor',
        ])->where('uuid', $uuid)->firstOrFail();
        if (!$stock_exit_request) {
            throw new ModelNotFoundException('Demande de sortie de stock non trouvée');
        }

        return $stock_exit_request;
    }

    public function create(array $data): EquipmentEntry
    {
        return EquipmentEntry::create($data);
    }

    public function update(EquipmentEntry $equipment_entry, array $data): EquipmentEntry
    {
        $equipment_entry->update($data);

        return $equipment_entry->refresh();
    }

    public function delete(EquipmentEntry $equipment_entry): bool
    {
        return DB::transaction(function () use ($equipment_entry) {

            // supprimer les items
            $equipment_entry->items()->delete();

            $equipment_entry->delete();

            return true;
        });
    }

    // public function validateEquipmentEntry(EquipmentEntry $equipment_entry, array $data): EquipmentEntry
    // {
    //     if ($data['status'] == 'approved') {
    //         $equipment_entry->update([
    //             'decision' => $data['decision'] ?? null,
    //             'status' => $data['status'] ?? 'approved',
    //             'approved_at'  => now(),
    //             'approved_by'=> auth()->user()->id,
    //             'rejected_by'=> null,
    //             'rejected_at'  => null,
    //             'rejection_reason' => null,
    //         ]);
    //     } elseif ($data['status'] == 'rejected' && !empty($data['rejection_reason'])) {

    //         $equipment_entry->update([
    //             'decision' => $data['decision'] ?? null,
    //             'status' => 'rejected',
    //             'rejected_at' => now(),
    //             'rejected_by'=> auth()->user()->id,
    //             'approved_by'=> null,
    //             'validated_at' => null,
    //             'rejection_reason' => $data['rejection_reason'] ,
    //         ]);
    //     }

    //     return $equipment_entry->refresh();
    // }

    // public function rejectEquipmentEntry(EquipmentEntry $equipment_entry, array $data): EquipmentEntry
    // {
    //     $equipment_entry->update([
    //         'decision' => $data['decision'] ?? null,
    //         'status' => 'rejected',
    //         'rejected_at'  => now(),
    //         'rejection_reason' => $data['rejection_reason'] ?? null,
    //     ]);

    //     return $equipment_entry->refresh();
    // }


    public function validateEquipmentEntry(EquipmentEntry $equipment_entry, array $data): EquipmentEntry
    {
        if ($data['status'] == 'approved') {
            $equipment_entry->update([
                'decision' => $data['decision'] ?? null,
                'status' => $data['status'] ?? 'approved',
                'approved_at'  => now(),
                'approved_by'=> auth()->user()->id,
                'rejected_by'=> null,
                'rejected_at'  => null,
                'rejection_reason' => null,
            ]);
        } elseif ($data['status'] == 'rejected' && !empty($data['rejection_reason'])) {

            $equipment_entry->update([
                'decision' => $data['decision'] ?? null,
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejected_by'=> auth()->user()->id,
                'approved_by'=> null,
                'validated_at' => null,
                'rejection_reason' => $data['rejection_reason'] ,
            ]);
        }

        return $equipment_entry->refresh();
    }

    public function rejectEquipmentEntry(EquipmentEntry $equipment_entry, array $data): EquipmentEntry
    {
        $equipment_entry->update([
            'decision' => $data['decision'] ?? null,
            'status' => 'rejected',
            'rejected_at'  => now(),
            'rejection_reason' => $data['rejection_reason'] ?? null,
        ]);

        return $equipment_entry->refresh();
    }
    
}