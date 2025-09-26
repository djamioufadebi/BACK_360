<?php

namespace Modules\ProductManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ProductManagement\Entities\SupplyRequest;
use Modules\ProductManagement\Repositories\Eloquent\SupplyRequestRepository;

class SupplyRequestService 
{
    public function __construct(protected SupplyRequestRepository $supply_request_repository)
    { }

    public function getSupplyRequests(Request $request)
    {
        return $this->supply_request_repository->getSupplyRequests($request);
    }

    public function getSupplyRequestsByUuid($uuid): SupplyRequest
    {
        return $this->supply_request_repository->getSupplyRequestsByUuid($uuid);
    }


    public function createSupplyRequest($data): SupplyRequest
    {
        $next_order_id = getNextModelID(SupplyRequest::class);

        return DB::transaction(function () use ($data, $next_order_id) {
            $supply_request = $this->supply_request_repository->create([
                'reference' => generateRegistration('DA', $next_order_id),
                'supply_request_date' => date('Y-m-d'),
                'status' => 'PENDING',
                'subject' => $data['subject'],
                'description' => $data['description'],
                'expressed_by' => $data['employee_id'],
            ]);

            return $supply_request;
        });
    }

    public function updateSupplyRequest($supply_request, $data): bool
    {
        return $this->supply_request_repository->update($supply_request, $data);
    }

    public function deleteSupplyRequest($supply_request): bool
    {
        return $this->supply_request_repository->delete($supply_request);
    }

    public function setSupplyRequestStatus($supply_request, $request)
    {
        return $this->supply_request_repository->updateStatus($supply_request, $request->status);
    }
}