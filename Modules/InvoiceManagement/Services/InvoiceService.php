<?php

namespace Modules\InvoiceManagement\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\BusinessRuleException;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Entities\Invoice;
use Modules\InvoiceManagement\Entities\Payment;
use Modules\InvoiceManagement\Entities\Proforma;
use Modules\OrderManagement\Services\OrderService;
use Modules\InvoiceManagement\Entities\DeliveryNote;
use Modules\ProductManagement\Services\ProductService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\InvoiceManagement\Entities\CashBoxOperation;
use Modules\InvoiceManagement\Entities\OperationCategory;
use Modules\ClientManagement\Repositories\Eloquent\ClientRepository;
use Modules\InvoiceManagement\Repositories\Eloquent\CashBoxRepository;
use Modules\InvoiceManagement\Repositories\Eloquent\InvoiceRepository;
use Modules\InvoiceManagement\Repositories\Eloquent\DeliveryNoteRepository;

class InvoiceService
{
    public function __construct(
        protected InvoiceRepository $invoice_repository,
        protected ProductService $product_service,
        //protected OrderService $order_service,
        protected PaymentService $payment_service,
        protected CashBoxOperationService $cash_box_operation_service,
        protected CashBoxRepository $cash_box_repository,
        protected ClientRepository $client_repository,
        protected DeliveryNoteRepository $delivery_note_repository
    ) {}

    public function getInvoicesByCashBox(CashBox $cash_box)
    {
        return $this->invoice_repository->invoicesByCashBox($cash_box);
    }

    public function getInvoiceByUuid(Invoice $invoice)
    {
        return $this->invoice_repository->findByUuid($invoice->uuid);
    }


    public function generateInvoiceReference(): string
    {
        $full_year = now()->year;

        $short_year = now()->format('y');

        $last_invoice = Invoice::where('year', $full_year)->orderByDesc('number')->first();

        $next_number = $last_invoice ? $last_invoice->number + 1 : 1;

        $number_formatted = str_pad($next_number, 3, '0', STR_PAD_LEFT);

        return "{$number_formatted}/F/INOV/{$short_year}";
    }


    public function calculateTotals($product_items, $discount = 0, $taib = 0): array
    {
        $t_tva = config('invoicemanagement.tax_configs.tax') / 100;
        $total_amount_ht = 0;
        $total_amount_ttc = 0;
        $taxe_amount = 0;
        $aib_amount = 0;

        foreach ($product_items as $item) {
            $quantity = (float) $item['quantity'];
            // C'est le P.U. TTC
            $unit_price = (float) $item['unit_price'];

            $item_total_ttc = $quantity * $unit_price;

            $total_amount_ttc += $item_total_ttc;

            $product = $this->product_service->getProductById($item['product_id']);
            if ($product->group_tax === 'B' || $product->group_tax === 'D') {
                $taxe_amount += ($t_tva * $item_total_ttc) / (1 + $t_tva);
            }
        }

        $total_amount_ht = $total_amount_ttc - $taxe_amount;

        if ($taib != 0) {
            $aib_amount = $total_amount_ht * ($taib / 100);
        }

        // Appliquer la remise globale
        $total_amount_ht += $aib_amount;
        $total_amount_ttc = $total_amount_ht + $taxe_amount;

        return [
            'total_amount_ht' => $total_amount_ht,
            'taxe_amount' => $taxe_amount,
            'aib_amount' => $aib_amount,
            'total_amount_ttc' => $total_amount_ttc,
        ];
    }


    public function createInvoice($data): Invoice
    {
        // if (!empty($data['order_id'])) {
        //     $order_exists = $this->checkIfOrderIsAlreadyFactured($data['order_id']);
        //     if ($order_exists) {
        //         throw new BusinessRuleException('Impossible d\'enregistrer cette facture. Commande déjà facturée.');
        //     }
        // }

        $amount_received_from_client = $data['amount_received_from_client'] ?? 0;
        $products_data = $data['products'] ?? [];
        $totals = $this->calculateTotals($products_data, $data['discount'] ?? 0, $data['taib'] ?? 0);

        return DB::transaction(function () use ($data, $amount_received_from_client, $totals) {
            $sold_out_date = null;
            $reference = $this->generateInvoiceReference($data['country']);
            $is_sold_out = false;
            $taib = isset($data['taib']) ? $data['taib'] / 100 : 0;

            $invoice_data = [
                //'order_id' => $data['order_id'] ?? null,
                'client_id' => $data['client_id'],
                'num_invoice' => $reference,
                'invoice_date' => $data['invoice_date'],
                'year' => Carbon::now()->year,
                'number' => intval(substr($reference, 0, 3)),
                'amount_received_from_client' => $amount_received_from_client,
                'total_amount_ht' => $totals['total_amount_ht'],
                'taxe_amount' => $totals['taxe_amount'],
                'aib_amount' => $totals['aib_amount'],
                'taib' => $taib,
                'total_amount_ttc' => $totals['total_amount_ttc'],
                'discount' => $data['discount'] ?? 0,
                'subject' => $data['subject'] ?? null,
                'cash_box_id' => $data['cash_box_id'],
                'is_sold_out' => $is_sold_out,
                'sold_out_date' => $sold_out_date,
                'country' => $data['country'],
                'note' => $data['note'] ?? null,
                'is_avoir' => $data['is_avoir'] ?? false,
                'payment_method' => $data['payment_method'],
                'data' => $data['products'] ?? [],
            ];

            // Créer la facture
            $invoice = $this->invoice_repository->create($invoice_data);

            // Si un montant de paiement est fourni
            if ($amount_received_from_client > 0) {

                $payment_data = [
                    'amount_paid' => $amount_received_from_client,
                    'payment_method' => $data['payment_method'],
                    'cash_box_id' => $data['cash_box_id'],
                ];
                $this->processInvoicePayment($invoice, $payment_data);
            }

            return $invoice;
        });
    }


    /**
     * Payer une facture ou faire un règlement
     *
     * @param  mixed $invoice
     * @param  mixed $payment_data
     * @return Payment
     */
    public function processInvoicePayment(Invoice $invoice, $payment_data): Payment
    {
        // Le montant à enregistrer est toujours le montant du paiement actuel
        $amount_paid = $payment_data['amount_paid'];

        // Calculer le total déjà payé sur cette facture
        $total_paid_before = $invoice->payments()->sum('amount_paid');

        // Calculer le solde restant avant ce nouveau paiement
        $rest_to_pay_before_payment = $invoice->total_amount_ttc - $total_paid_before;


        if ($invoice->is_sold_out) {
            throw new BusinessRuleException('Cette facture a déjà été entièrement payée.');
        }

        if ($amount_paid > $rest_to_pay_before_payment) {
            throw new BusinessRuleException('Le montant du paiement (' . $amount_paid . ') ne peut pas dépasser le solde restant (' . $rest_to_pay_before_payment . ') de la facture.');
        }

        $new_total_paid = $total_paid_before + $amount_paid;
        $rest_to_pay = max(0, $invoice->total_amount_ttc - $new_total_paid);

        $payment_creation_data = [
            'invoice_id' => $invoice->id,
            'amount_paid' => $amount_paid,
            'rest_to_pay' => $rest_to_pay,
            'payment_date' => Carbon::now(),
            'payment_method' => $payment_data['payment_method'],
            'created_by' => auth()->id(),
        ];

        $payment = $this->payment_service->createPayment($payment_creation_data);

        // Mettre à jour le statut de la facture si elle est entièrement payée
        if ($rest_to_pay <= 0) {
            $invoice->update([
                'is_sold_out' => true,
                'sold_out_date' => Carbon::now(),
            ]);
        }

        // Verrouiller l'enregistrement de la caisse
        $cash_box = CashBox::where('id', $payment_data['cash_box_id'])->lockForUpdate()->first();
        if (!$cash_box) {
            throw new ModelNotFoundException('Caisse non trouvée');
        }

        // Calculer le nouveau solde
        $new_cash_box_balance = $cash_box->balance + $amount_paid;

        // Mettre à jour l'enregistrement de la caisse avec le nouveau solde
        $cash_box->update([
            'balance' => $new_cash_box_balance,
            'updated_by' => auth()->id(),
        ]);

        $operation_category_id = OperationCategory::where('name', 'FACTURES')->value('id');

        $last_operation = CashBoxOperation::latest('created_at')->first();
        $current_balance = $last_operation ? $last_operation->after_balance : 0;

        $cash_box_operation_data = [
            'cash_box_id' => $payment_data['cash_box_id'],
            'description' => 'Encaissement de la facture ' . $invoice->num_invoice,
            'amount' => $amount_paid,
            'operation_category_id' => $operation_category_id,
            'type' => 'REVENUE',
            'operation_date' => Carbon::now(),
            'after_balance' => $current_balance + $amount_paid,
            'payment_method' => $payment_data['payment_method'],
        ];

        $this->cash_box_operation_service->createCashBoxOperation($cash_box, $cash_box_operation_data);

        return $payment;
    }

    /**
     * Annuler un règlement
     *
     * @param  mixed $payment
     * @return void
     */
    public function cancelPayment(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {

            $invoice = $payment->invoice;

            $invoice->update([
                'is_sold_out' => false,
                'sold_out_date' => null,
            ]);

            $payment_deleted = $this->payment_service->deletePayment($payment);

            if ($payment_deleted) {
            }
        });
    }


    public function deleteInvoice(Invoice $invoice): bool
    {
        return $this->invoice_repository->delete($invoice);
    }

    // private function checkIfOrderIsAlreadyFactured($order_id): bool
    // {
    //     return Invoice::where('order_id', $order_id)->exists();
    // }

    public function createInvoiceFromProforma(Proforma $proforma, CashBox $cash_box): Invoice
    {
        // Ne pas créer de facture si la proforma est déjà associée à une facture
        if ($proforma->status === 'INVOICED') {
            throw new BusinessRuleException("Cette proforma est déjà facturée.");
        }

        return DB::transaction(function () use ($proforma, $cash_box) {
            $now = Carbon::now();
            $new_reference = $this->generateInvoiceReference();
            $products = collect($proforma->data)->map(function ($product) {
                return [
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                    'unit_price' => $product['unit_price'],
                ];
            })->values()->all();
            $invoice_data = [
                //'order_id' => $proforma->order_id,
                'client_id' => $proforma->client_id,
                'note' => $proforma->note,
                'data' => $products,
                'total_amount_ht' => $proforma->total_amount_ht,
                'taxe_amount' => $proforma->taxe_amount,
                'total_amount_ttc' => $proforma->total_amount_ttc,
                'aib_amount' => $proforma->aib_amount,
                'total_amount' => $proforma->total_amount,
                'uuid' => $proforma->uuid,
                'country' => $proforma->country,
                'num_invoice' => $new_reference,
                'invoice_date' => $now,
                'year' => $now->year,
                'number' => intval(substr($new_reference, 0, 3)),
                'cash_box_id' => $cash_box->id,
            ];

            $invoice = $this->invoice_repository->create($invoice_data);

            $proforma->update([
                'status' => 'INVOICED',
            ]);

            return $invoice;
        });
    }

    public function createInvoiceFromDeliveryNote(DeliveryNote $delivery_note, CashBox $cash_box): Invoice
    {
        if ($delivery_note->is_invoiced) {
            throw new BusinessRuleException("Ce bon de livraison a déjà été facturé.");
        }

        if (!$delivery_note->client_id) {
            throw new BusinessRuleException("Le bon de livraison doit être lié à un client.");
        }


        return DB::transaction(function () use ($delivery_note, $cash_box) {

            $client = $this->client_repository->getClientById($delivery_note->client_id);
            if (!$client) {
                throw new BusinessRuleException("Ce client n'existe pas.");
            }
            $type_client = $client->type_client;
            $products_with_prices = collect($delivery_note->data)->map(function ($product_item) use ($type_client) {
                $product = $this->product_service->getProductById($product_item['product_id']);

                $product_item['unit_price'] = ($type_client === 'STANDARD' ? $product->price : $product->partner_price) ?? 0;

                return $product_item;
            })->values()->all();

            $totals = $this->calculateTotals($products_with_prices);
            $new_reference = $this->generateInvoiceReference();
            $invoice_data = [
                //'order_id' => $delivery_note->order_id,
                'client_id' => $delivery_note->client_id,
                'num_invoice' => $new_reference,
                'invoice_date' => now(),
                'bl_code' => $delivery_note->num_delivery_note,
                'year' => now()->year,
                'number' => intval(substr($new_reference, 0, 3)),
                'data' => $products_with_prices,
                'total_amount_ht' => $totals['total_amount_ht'],
                'taxe_amount' => $totals['taxe_amount'],
                'total_amount_ttc' => $totals['total_amount_ttc'],
                'aib_amount' => $totals['aib_amount'] ?? 0,
                'created_by' => Auth::id(),
                'comment' => $delivery_note->comment,
                'cash_box_id' => $cash_box->id,
                'country' => $delivery_note->country,
                'payment_method' => 'CHEQUES'
            ];

            $invoice = $this->invoice_repository->create($invoice_data);
            
            $this->delivery_note_repository->update($delivery_note, ['is_invoiced' => true]);

            return $invoice;
        });
    }
}
