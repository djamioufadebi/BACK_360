<?php

namespace Modules\InvoiceManagement\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Modules\InvoiceManagement\Entities\CashBox;

interface CashBoxRepositoryInterface
{
    public function all(): Collection;

    public function findByUuid($uuid): CashBox;

    public function create($data): CashBox;

    public function update(CashBox $cash_box, $data): bool;

    public function delete(CashBox $cash_box): bool;
}