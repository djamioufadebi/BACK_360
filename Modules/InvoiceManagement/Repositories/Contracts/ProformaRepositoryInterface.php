<?php

namespace Modules\InvoiceManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\InvoiceManagement\Entities\Proforma;

interface ProformaRepositoryInterface
{
    public function getAllProformas(Request $request);

    public function getClientProformas(Request $request): AnonymousResourceCollection;

    public function create($order_data): Proforma;

    public function getProformaByUuid($uuid): Proforma;

    public function getProformaById($id): Proforma;

    public function update(Proforma $proforma, $new_data): bool;

    public function delete(Proforma $proforma): bool;
    
}