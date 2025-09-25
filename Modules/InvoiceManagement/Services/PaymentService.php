<?php

namespace Modules\InvoiceManagement\Services;

use App\Exceptions\BusinessRuleException;
use Modules\InvoiceManagement\Entities\Invoice;
use Modules\InvoiceManagement\Entities\Payment;
use Modules\InvoiceManagement\Repositories\Eloquent\InvoiceRepository;
use Modules\InvoiceManagement\Repositories\Eloquent\PaymentRepository;

class PaymentService
{

    public function __construct(
        protected PaymentRepository $payment_repository,
        protected InvoiceRepository $invoice_repository
    ) {}

    public function getInvoicePayments(Invoice $invoice)
    {
        return $this->payment_repository->all($invoice);
    }

    public function findPayment($id)
    {
        $payment = $this->payment_repository->findById($id);
        if (!$payment) {
            throw new BusinessRuleException('Paiement non trouvé');
        }
        return $payment;
    }

    public function createPayment($data): Payment
    {
        $invoice = $this->invoice_repository->findById($data['invoice_id']);
        //$new_rest_to_pay = $invoice->rest_to_pay - $data['amount_paid'];
        //$data['rest_to_pay'] = $new_rest_to_pay > 0 ? $new_rest_to_pay : 0;

        $payment = $this->payment_repository->create($data);
        $invoice->update(['rest_to_pay' => $data['rest_to_pay']]);

        return $payment;
    }

    public function updatePayment($id, $data): bool
    {
        $payment = $this->findPayment($id);
        if (!$payment) {
            return false;
        }

        $invoice = $payment->invoice;
        // Retirer l'ancien montant
        $invoice->rest_to_pay += $payment->amount_paid;
        // Ajouter le nouveau montant
        $invoice->rest_to_pay -= $data['amount_paid'];
        $invoice->rest_to_pay = $invoice->rest_to_pay > 0 ? $invoice->rest_to_pay : 0;

        $payment->rest_to_pay = $invoice->rest_to_pay;

        $updated = $this->payment_repository->update($payment, $data);
        if ($updated) {
            $invoice->update(['rest_to_pay' => $invoice->rest_to_pay]);
        }

        return $updated;
    }

    public function deletePayment(Payment $payment): bool
    {
        return $this->payment_repository->delete($payment);
    }
}
