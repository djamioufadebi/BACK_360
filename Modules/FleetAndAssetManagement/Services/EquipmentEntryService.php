<?php

namespace Modules\FleetAndAssetManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exceptions\BusinessRuleException;
use Illuminate\Database\Eloquent\Collection;
use Modules\ProductManagement\Entities\ProductStore;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\FleetAndAssetManagement\Entities\EquipmentEntry;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Repositories\Eloquent\EquipmentEntryRepository;

class EquipmentEntryService
{
    public function __construct(protected EquipmentEntryRepository $equipment_entry_repository) {}

    public function getAllEquipmentEntries(Request $request): AnonymousResourceCollection
    {
        return $this->equipment_entry_repository->all($request);
    }

    public function getEquipmentEntryByUuid(string $uuid): EquipmentEntry
    {
        $equipment_entry = $this->equipment_entry_repository->findByUuid($uuid);
        if (! $equipment_entry) {
            throw new ModelNotFoundException('Aucune d\'équipement non trouvée.');
        }

        return $equipment_entry;
    }

    // la table qui permet de mettre à jour le stock du production est  ProductStore
    // la table qui permet de mettre à jour le stock du production est  ProductStore

    public function createEquipmentEntry($data): EquipmentEntry
    {
        return DB::transaction(function () use ($data) {

            // GÉNÉRATION AUTOMATIQUE DE LA RÉFÉRENCE
            // $data['reference'] = generateEquipmentEntryReference();

            // Créer la demande d'abord
            $equipment_entry = $this->equipment_entry_repository->create($data);

            // Puis attacher les items via la relation
            if (! empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $equipment_entry->items()->create([
                        'product_id' => $item['product_id'],
                        'requested_quantity' => $item['requested_quantity'] ?? null,
                        'comment' => $item['comment'] ?? null,
                        'batch_number' => $item['batch_number'] ?? null,
                        'expiry_date' => $item['expiry_date'] ?? null,
                    ]);
                }
            }

            // Mettre à jour le stock
            $this->updateStock($equipment_entry);

            return $equipment_entry;
        });
    }

    //updateStock
    public function updateStock(EquipmentEntry $equipment_entry)
    {
        
        return DB::transaction(function () use ($equipment_entry) {
            // Mise à jour du stock pour chaque ligne
            foreach ($equipment_entry->lines as $line) {
                $equipmentId = $line->equipment_id ?? null;

                ProductStore::updateOrCreate(
                    [
                        'product_id' => $equipmentId,
                        'store_id' => $equipment_entry->store_id,
                    ],
                    [
                        'stock' => DB::raw("COALESCE(stock, 0) + {$line->quantity}"),
                    ]
                );
            }
        });
    }

    public function findByUuid(string $uuid): ?EquipmentEntry
    {
        return $this->equipment_entry_repository->findByUuid($uuid);
    }

    public function updateEquipmentEntry(EquipmentEntry $equipment_entry, $data): EquipmentEntry
    {
        return DB::transaction(function () use ($equipment_entry, $data) {

            $equipment_entry = $this->equipment_entry_repository->update($equipment_entry, $data);

            // Mettre à jour la référence
            $equipment_entry->reference = $data['reference'] ?? $equipment_entry->reference;
            // Mettre à jour les items via la relation
            if (! empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $equipment_entry_item = $equipment_entry->items()->where('product_id', $item['product_id'])->first();
                    if ($equipment_entry_item) {
                        $equipment_entry_item->update([
                            'requested_quantity' => $item['requested_quantity'] ?? null,
                            'comment' => $item['comment'] ?? null,
                            'batch_number' => $item['batch_number'] ?? null,
                            'expiry_date' => $item['expiry_date'] ?? null,
                        ]);
                    } else {
                        $equipment_entry->items()->create([
                            'product_id' => $item['product_id'],
                            'requested_quantity' => $item['requested_quantity'] ?? null,
                            'comment' => $item['comment'] ?? null,
                            'batch_number' => $item['batch_number'] ?? null,
                            'expiry_date' => $item['expiry_date'] ?? null,
                        ]);
                    }
                }
            }
            $this->updateStock($equipment_entry);

            return $equipment_entry;
        });
    }

    /**
     * Appelle le repository pour supprimer une étiquette
     *
     * @param  mixed  $uuid
     */
    public function deleteEquipmentEntry(EquipmentEntry $equipment_entry): bool
    {
        return $this->equipment_entry_repository->delete($equipment_entry);
    }

    /**
     * Valider une entrée en stock
     * Augmente les quantités en stock dans ProductStore
     */
    public function validateEquipmentEntry(EquipmentEntry $equipment_entry): EquipmentEntry
    {
        return DB::transaction(function () use ($equipment_entry) {
         

            // Mise à jour du statut
            $equipment_entry->update([
                'status' => 'validated',
                'validated_at' => now(),
                'validated_by' => auth()->id(),
                'approved_at' => now(),
                'approved_by' => auth()->id(),
            ]);

            $this->updateStock($equipment_entry);

            return $equipment_entry->fresh(['lines', 'store', 'validator']);
        });
    }

    /**
     * Rejeter une demande de sortie de stock
     */
    public function rejectEquipmentEntry(EquipmentEntry $equipment_entry, array $data): EquipmentEntry
    {
        $this->equipment_entry_repository->rejectEquipmentEntry($equipment_entry, $data);

        return $equipment_entry;
    }

    public function getEquipmentEntryLines(EquipmentEntry $equipment_entry): Collection
    {
        return $equipment_entry->lines;
    }
}
