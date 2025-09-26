<?php

namespace Modules\ProductManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Modules\ProductManagement\Entities\SupplyRequest;
use Modules\ProductManagement\Repositories\Contracts\SupplyRequestRepoInterface;
use Modules\ProductManagement\Transformers\SupplyRequestResource;

class SupplyRequestRepository implements SupplyRequestRepoInterface
{
    public function getSupplyRequests(Request $request)
    {
        $query = SupplyRequest::query();
        $query->with(['employee']);
        $supply_requests = customMultipleResearch($query, $request->all(), ['reference']);
        return $supply_requests;
    }

    public function create($data): SupplyRequest
    {
        return SupplyRequest::create($data);
    }

    public function getSupplyRequestsByUuid($supply_request_uuid): SupplyRequest
    {
        $supply_request = SupplyRequest::where('uuid', $supply_request_uuid)->first();
        if (! $supply_request) {
            throw new ModelNotFoundException('Demande Approvisionnement non trouvé.');
        }
        return $supply_request;
    }


    public function update($supply, $new_data): bool
    {
        return $supply->update($new_data);
    }

    public function delete(SupplyRequest $supply_request): bool
    {
        return $supply_request->delete();
    }

    public function updateStatus(SupplyRequest $supply_request, $status): bool
    {
        $supply_request->status = $status;
        return $supply_request->save();
    }
}