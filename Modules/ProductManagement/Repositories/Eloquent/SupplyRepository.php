<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use Modules\ProductManagement\Entities\Supply;
use Modules\ProductManagement\Entities\SupplyAllocation;
use Modules\ProductManagement\Entities\SupplyDetail;
use Modules\ProductManagement\Repositories\Contracts\SupplyRepositoryInterface;
use Modules\ProductManagement\Transformers\SupplyResource;

class SupplyRepository implements SupplyRepositoryInterface
{
    public function getSupplies(Request $request): AnonymousResourceCollection
    {
        $query = Supply::query();
        $query->with(['store', 'supply_details', 'supply_details.product']);
        $supplies = customMultipleResearch($query, $request->all(), ['reference']);
        return SupplyResource::collection($supplies);
    }

    public function getSupplyByUuid($uuid): Supply
    {
        $supply = Supply::with(['store', 'supply_details'])->where('uuid', $uuid)->first();
        if (! $supply) {
            throw new ModelNotFoundException('Approvisionnement non trouvé.');
        }
        return $supply;
    }

    public function getSupplyDetailByUuid($supply_detail_uuid): SupplyDetail
    {
        $supply_detail = SupplyDetail::where('uuid', $supply_detail_uuid)->first();
        if (! $supply_detail) {
            throw new ModelNotFoundException('Détail Approvisionnement non trouvé.');
        }
        return $supply_detail;
    }

    public function getSupplyDetailById($supply_detail_id): SupplyDetail
    {
        $supply_detail = SupplyDetail::where('id', $supply_detail_id)->first();
        if (! $supply_detail) {
            throw new ModelNotFoundException('Détail Approvisionnement non trouvé.');
        }
        return $supply_detail;
    }

    public function create($data): Supply
    {
        return Supply::create($data);
    }


    public function update(Supply $supply, $new_supply_data): bool
    {
        return $supply->update($new_supply_data);
    }

    public function cancel(Supply $supply): bool
    {
        return $supply->update(['status' => 'CANCELED']);
    }

    public function createSupplyAllocation($data): SupplyAllocation
    {
        return SupplyAllocation::create($data);
    }

    public function deleteSupplyAllocation(SupplyAllocation $supply_allocation): bool
    {
        return $supply_allocation->delete();
    }

    public function updateStatus(Supply $supply, $status): bool
    {
        $supply->status = $status;
        return $supply->save();
    }
}
