<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Entities\EquipmentDocument;
use Modules\FleetAndAssetManagement\Transformers\EquipmentDocumentListResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\EquipmentDocumentInterface;

class EquipmentDocumentRepository implements EquipmentDocumentInterface
{
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = EquipmentDocument::with(['equipment']);

        $searchable = ['equipment_id',
        'document_id',
        'document_type',
        'title',
        'file_path',
        'file_name',
        'status',
        'expires_at',
        'reminder_days_before',
        'created_by',
        'updated_by'];

        $query->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $anomalies = $this->applyDynamicPagination($q, $request, $searchable);

        return EquipmentDocumentListResource::collection($anomalies);
    }

    public function findById(int $id): ?EquipmentDocument
    {
        $equipmentDocument = EquipmentDocument::with(['equipment', 'creator', 'editor', 'document'])->find($id);
        if (! $equipmentDocument) {
            throw new ModelNotFoundException('equipment document non trouvée');
        }

        return $equipmentDocument;
    }

    public function findByUuid(string $uuid): ?EquipmentDocument
    {
        $equipmentDocument = EquipmentDocument::with(['equipment', 'creator', 'editor', 'document'])->where('uuid', $uuid)->first();
        if (! $equipmentDocument) {
            throw new ModelNotFoundException('equipment document non trouvée');
        }

        return $equipmentDocument;
    }

    public function create(array $data): EquipmentDocument
    {
        return EquipmentDocument::create($data);
    }

    public function update(EquipmentDocument $equipmentDocument, array $data): EquipmentDocument
    {
        $equipmentDocument->update($data);

        return $equipmentDocument->refresh();
    }

    public function delete(EquipmentDocument $equipmentDocument): bool
    {
        $equipmentDocument->delete();

        return true;
    }
}