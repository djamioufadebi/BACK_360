<?php

namespace Modules\InvoiceManagement\Repositories\Eloquent;

use Illuminate\Database\Eloquent\Collection;
use Modules\InvoiceManagement\Entities\Invoice;
use Modules\InvoiceManagement\Entities\Payment;
use Modules\InvoiceManagement\Repositories\Contracts\PaymentRepositoryInterface;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function all(Invoice $invoice): Collection
    {
        return Payment::with('invoice')->where('invoice_id', $invoice->id)->get();
    }

    public function findById($id): ?Payment
    {
        return Payment::find($id);
    }

    public function create($data): Payment
    {
        return Payment::create($data);
    }

    public function update(Payment $payment, $data): bool
    {
        return $payment->update($data);
    }

    public function delete(Payment $payment): bool
    {
        return $payment->delete();
    }
}