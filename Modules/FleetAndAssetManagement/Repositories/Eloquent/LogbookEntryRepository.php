<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\FleetAndAssetManagement\Entities\LogbookEntry;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\LogbookEntryListResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\LogbookEntryInterface;

class LogbookEntryRepository implements LogbookEntryInterface
{
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = LogbookEntry::with(['equipment']);

        $searchable = [
            'equipment_id',
            'driver_id',
            'log_date',
            'site_id',
            'destination',
            'work_performed',
            'odometer_start',
            'odometer_end',
            'horameter_start',
            'horameter_end',
            'fuel_added_liters',
            'fuel_price_per_liter',
            'fuel_cost',
            'metadata',
            'observations',
            'anomaly_reported',
            'signature',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'
        ];

        $query->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $logbook_entries = $this->applyDynamicPagination($q, $request, $searchable);

        return LogbookEntryListResource::collection($logbook_entries);
    }

    public function findById(int $id): ?LogbookEntry
    {
        $logbook_entry = LogbookEntry::with(['equipment', 'creator', 'editor', 'site', 'driver'])->find($id);
        if (!$logbook_entry) {
            throw new ModelNotFoundException('carnet de bord non trouvée');
        }

        return $logbook_entry;
    }

    public function findByUuid(string $uuid): ?LogbookEntry
    {
        $logbook_entry = LogbookEntry::with(['equipment', 'creator', 'editor', 'site', 'driver'])->where('uuid', $uuid)->first();
        if (!$logbook_entry) {
            throw new ModelNotFoundException('carnet de bord non trouvée');
        }

        return $logbook_entry;
    }

    public function create(array $data): LogbookEntry
    {
        return LogbookEntry::create($data);
    }

    public function update(LogbookEntry $logbook_entry, array $data): LogbookEntry
    {
        $logbook_entry->update($data);

        return $logbook_entry->refresh();
    }

    public function delete(LogbookEntry $logbook_entry): bool
    {
        $logbook_entry->delete();

        return true;
    }
}
