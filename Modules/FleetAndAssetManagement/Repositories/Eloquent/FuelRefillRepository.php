<?php

namespace Modules\FleetAndAssetManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Modules\FileManagement\Services\DocumentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\FleetAndAssetManagement\Entities\FuelRefill;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\FleetAndAssetManagement\Transformers\FuelRefillListResource;
use Modules\FleetAndAssetManagement\Repositories\Contracts\FuelRefillInterface;

class FuelRefillRepository implements FuelRefillInterface
{
    use DynamicQueryTrait;

    public function __construct(protected DocumentService $document_service) {}

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = FuelRefill::with(['equipment']);

        $searchable = ['equipment_id',
            'date',
            'liters',
            'price_per_liter',
            'cost',
            'supplier_id',
            'odometer_at_refill',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at'];

        $query->orderByDesc('created_at');

        $q = $this->applyDynamicSearch($query, $request, $searchable);

        $fuelrefills = $this->applyDynamicPagination($q, $request, $searchable);

        return FuelRefillListResource::collection($fuelrefills);
    }

    public function findById(int $id): ?FuelRefill
    {
        $fuelrefill = FuelRefill::with(['equipment', 'creator', 'editor', 'supplier'])->find($id);
        if (! $fuelrefill) {
            throw new ModelNotFoundException('Recharge non trouvée');
        }

        return $fuelrefill;
    }

    public function findByUuid(string $uuid): ?FuelRefill
    {
        $fuelrefill = FuelRefill::with(['equipment', 'creator', 'editor', 'supplier'])->where('uuid', $uuid)->first();
        if (! $fuelrefill) {
            throw new ModelNotFoundException('Recharge non trouvée');
        }

        return $fuelrefill;
    }

    public function create(array $data): FuelRefill
    {
        $createdFuelRefill = FuelRefill::create($data);
        if (isset($data['receipt']) && $data['receipt']) {
            $document = $this->document_service->createDocument($createdFuelRefill, $data['receipt'], 'fuel_refills_receipts');
            $createdFuelRefill->update([
                'receipt_path' => $document->document_path,
            ]);
        }

        return $createdFuelRefill;
    }

    public function update(FuelRefill $fuelrefill, array $data): FuelRefill
    {
        $fuelrefill->update($data);

        $existingDocument = $fuelrefill->document()->first();

        if (isset($data['receipt']) && $data['receipt']) {
            $document = $this->document_service->updateDocument(
                $existingDocument,
                $fuelrefill,
                $data['receipt'],
                'fuel_refills_receipts'
            );
            $fuelrefill->update([
                'receipt_path' => $document->document_path,
            ]);
        } elseif ($existingDocument) {
            $this->document_service->deleteDocument($existingDocument, 'fuel_refills_receipts');
            $fuelrefill->update(['receipt_path' => null]);
        }

        return $fuelrefill->refresh();
    }

    public function delete(FuelRefill $fuelrefill): bool
    {
        return DB::transaction(function () use ($fuelrefill) {
            if ($fuelrefill->document()->first()) {
                $this->document_service->deleteDocument($fuelrefill->document()->first(), 'fuel_refills_receipts');
            }
            $fuelrefill->delete();
            return true;
        });
    }


}
