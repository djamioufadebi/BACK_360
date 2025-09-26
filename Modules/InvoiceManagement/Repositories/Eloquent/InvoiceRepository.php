<?php

namespace Modules\InvoiceManagement\Repositories\Eloquent;

use App\Exceptions\BusinessRuleException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Entities\Invoice;
use Modules\InvoiceManagement\Entities\Payment;
use Modules\InvoiceManagement\Repositories\Contracts\InvoiceRepositoryInterface;

class InvoiceRepository implements InvoiceRepositoryInterface
{

    public function invoicesByCashBox(CashBox $cash_box)
    {
        return Invoice::with(['client'])->where('cash_box_id', $cash_box->id)->orderBy('created_at','desc')->get();
    }


    public function findByUuid($uuid): Invoice
    {
        $invoice = Invoice::where('uuid', $uuid)->first();
        if (!$invoice) {
            throw new ModelNotFoundException('Facture non trouvée');
        }
        return $invoice;
    }

    public function findById($id): Invoice
    {
        $invoice = Invoice::find($id);
        if (!$invoice) {
            throw new ModelNotFoundException('Facture non trouvée');
        }
        return $invoice;
    }

    public function create(array $data): Invoice
    {
        return Invoice::create($data);
    }


    public function update(Invoice $invoice, $data): bool
    {
        return $invoice->update($data);
    }

    public function delete(Invoice $invoice): ?bool
    {
        if ($invoice->amount_received_from_client > 1 || $invoice->is_sold_out == true) {
            throw new BusinessRuleException('Impossible de supprimer cette facture. Un payment a déjà eu lieu.');
        }

        if ($invoice->is_normalize == true || $invoice->is_avoir == true) {
            throw new BusinessRuleException('Impossible de supprimer cette facture. Elle a été déjà normalisée.');
        }

        $payments = Payment::where('invoice_id', $invoice->id)->get();
        if (count($payments) > 0) {
            throw new BusinessRuleException('Impossible de supprimer cette facture. Un payment a déjà eu lieu.');
        }

        return $invoice->delete();
    }
}
