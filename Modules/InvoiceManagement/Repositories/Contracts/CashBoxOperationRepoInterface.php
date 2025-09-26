<?php

namespace Modules\InvoiceManagement\Repositories\Contracts;

use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Entities\CashBoxOperation;

interface CashBoxOperationRepoInterface
{
    public function getByCashBox(CashBox $cash_box);
    public function findByUuid($uuid): CashBoxOperation;
    public function create($data): CashBoxOperation;
    public function update(CashBoxOperation $cash_box_operation, $data): CashBoxOperation;
    public function delete(CashBoxOperation $cash_box_operation): bool;
}