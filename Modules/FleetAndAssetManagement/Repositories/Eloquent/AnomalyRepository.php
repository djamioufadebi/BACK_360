<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\Anomaly;
use Modules\FleetAndAssetManagement\Repositories\Contracts\AnomalyInterface;
use Modules\FleetAndAssetManagement\Transformers\AnomalyListResource;

class AnomalyRepository implements AnomalyInterface
{
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Anomaly::with(['equipment']);

        $searchable = ['equipment_id',
            'logbook_entry_id',
            'reported_by',
            'reported_at',
            'anomaly_date',
            'title',
            'description',
            'severity',
            'status',
            'resolved_at',
            'resolved_by',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at', ];

        $query->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $anomalies = $this->applyDynamicPagination($q, $request, $searchable);

        return AnomalyListResource::collection($anomalies);
    }

    public function findById(int $id): ?Anomaly
    {
        $anomaly = Anomaly::with(['equipment', 'creator', 'editor', 'reported_by', 'resolved_by', 'logbook_entry'])->find($id);
        if (! $anomaly) {
            throw new ModelNotFoundException('anomalie non trouvée');
        }

        return $anomaly;
    }

    public function findByUuid(string $uuid): ?Anomaly
    {
        $anomaly = Anomaly::with(['equipment', 'creator', 'editor', 'reported_by', 'resolved_by', 'logbook_entry'])->where('uuid', $uuid)->first();
        if (! $anomaly) {
            throw new ModelNotFoundException('anomalie non trouvée');
        }

        return $anomaly;
    }

    public function create(array $data): Anomaly
    {
        return Anomaly::create($data);
    }

    public function update(Anomaly $anomaly, array $data): Anomaly
    {
        $anomaly->update($data);

        return $anomaly->refresh();
    }

    public function delete(Anomaly $anomaly): bool
    {
        $anomaly->delete();

        return true;
    }
}
