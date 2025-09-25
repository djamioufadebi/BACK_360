<?php

namespace Modules\InvoiceManagement\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Modules\InvoiceManagement\Entities\Invoice;
use Modules\InvoiceManagement\Entities\Payment;

interface PaymentRepositoryInterface
{
    public function all(Invoice $invoice): Collection;
    public function findById($id): ?Payment;
    public function create($data): Payment;
    public function update(Payment $payment, $data): bool;
    public function delete(Payment $payment): bool;
}