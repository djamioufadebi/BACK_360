<?php

namespace Modules\InvoiceManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Entities\CashBoxOperation;
use Modules\InvoiceManagement\Repositories\Contracts\CashBoxOperationRepoInterface;

class CashBoxOperationRepository implements CashBoxOperationRepoInterface
{
    public function getByCashBox(CashBox $cash_box)
    {
        return CashBoxOperation::with('operation_category', 'creator')->where('cash_box_id', $cash_box->id)->orderBy('created_at' ,'desc')->get();
    }

    public function findByUuid($uuid): CashBoxOperation
    {
        $cash_box_operation = CashBoxOperation::where('uuid', $uuid)->first();
        if (!$cash_box_operation) {
            throw new ModelNotFoundException('Opération de caisse non trouvée');
        }
        return $cash_box_operation;
    }

    public function create($data): CashBoxOperation
    {
        return CashBoxOperation::create($data);
    }

    public function update(CashBoxOperation $cash_box_operation, $data): CashBoxOperation
    {
        $cash_box_operation->update($data);
        return $cash_box_operation;
    }

    public function delete(CashBoxOperation $cash_box_operation): bool
    {
        return $cash_box_operation->delete();
    }
}