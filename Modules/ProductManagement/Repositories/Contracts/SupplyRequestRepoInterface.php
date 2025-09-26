<?php

namespace Modules\ProductManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\ProductManagement\Entities\SupplyRequest;

interface SupplyRequestRepoInterface
{
  
    public function getSupplyRequests(Request $request);

 
    public function getSupplyRequestsByUuid($uuid): SupplyRequest;


    public function create($data): SupplyRequest;


    public function update(SupplyRequest $supply, $data): bool;


    public function updateStatus(SupplyRequest $supply_request, $status): bool;
}