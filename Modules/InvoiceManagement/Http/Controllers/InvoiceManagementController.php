<?php

namespace Modules\InvoiceManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Entities\DeliveryNote;
use Modules\InvoiceManagement\Entities\Invoice;
use Modules\InvoiceManagement\Entities\Payment;
use Modules\InvoiceManagement\Entities\Proforma;
use Modules\InvoiceManagement\Enums\PaymentMethods;
use Modules\InvoiceManagement\Http\Requests\InvoiceRequest;
use Modules\InvoiceManagement\Http\Requests\PaymentRequest;
use Modules\InvoiceManagement\Services\InvoiceService;
use Modules\InvoiceManagement\Services\NormalizationService;
use Modules\InvoiceManagement\Services\PaymentService;
use Modules\InvoiceManagement\Transformers\InvoiceListResource;
use Modules\InvoiceManagement\Transformers\InvoiceResource;
use Modules\InvoiceManagement\Transformers\PaymentMethodResource;
use Modules\InvoiceManagement\Transformers\PaymentResource;

/**
 * @group Gestion Factures - Admin
 *
 * Ces points de terminaisons permettent de gérer les proformas du côté des administrateurs.
 * 
 */
class InvoiceManagementController extends Controller
{
    public function __construct(
        protected InvoiceService $invoice_service,
        protected PaymentService $payment_service,
        protected NormalizationService $normalization_service
    ) {}

    /**
     * Obtenir toutes les factures
     *
     * Ce point de terminaison permet d'accéder à la liste des factures.
     *
     * @authenticated
     */
    public function getInvoicesByCashBox(CashBox $cash_box)
    {
        $invoices = $this->invoice_service->getInvoicesByCashBox($cash_box);
        return successResponse('Liste des factures', InvoiceListResource::collection($invoices));
    }

    /**
     * Obtenir le détail d'une facture
     *
     * Ce point de terminaison permet d'avoir le détail d'une facture.
     *
     * @authenticated
     *
     */
    public function show(Invoice $invoice)
    {
        $this->invoice_service->getInvoiceByUuid($invoice);
        $invoice->loadMissing(['contact', 'client', 'cash_box', 'creator', 'editor', 'emecef_detail']);
        return successResponse('Détail facture', new InvoiceResource($invoice));
    }

    /**
     * Ajouter une facture
     *
     * Ce point de terminaison permet d'ajouter une facture.
     *
     * @authenticated
     */
    public function store(InvoiceRequest $request)
    {
        $invoice = $this->invoice_service->createInvoice($request->validated());
        return createdResponse('Facture créée avec succès', new InvoiceResource($invoice));
    }



    /**
     * Annuler une facture
     *
     * Ce point de terminaison permet de supprimer ou d'annuler une facture.
     *
     * @authenticated
     * 
     */
    public function destroy(Invoice $invoice)
    {
        $this->invoice_service->deleteInvoice($invoice);
        return successResponse('Facture annulée avec succès');
    }

    /**
     * Obtenir toutes les méthodes de paiement
     *
     * Ce point de terminaison permet d'accéder à la liste des méthodes de paiement.
     *
     * @authenticated
     */
    public function paymentMethods()
    {
        $payment_methods = PaymentMethods::toArray();

        $formatted_payment_methods = [];
        foreach ($payment_methods as $value => $label) {
            $formatted_payment_methods[] = ['value' => $value, 'label' => $label];
        }

        return successResponse('Liste des méthodes de paiement', PaymentMethodResource::collection($formatted_payment_methods));
    }

    /**
     * Obtenir les règlements d'une facture
     *
     * Ce point de terminaison permet d'accéder à la liste des règlements d'une facture.
     *
     * @authenticated
     */
    public function getInvoicePayments(Invoice $invoice)
    {
        $payments = $this->payment_service->getInvoicePayments($invoice);
        return successResponse('Liste des paiements de la facture', PaymentResource::collection($payments));
    }

    /**
     * Normaliser une facture
     *
     * Ce point de terminaison permet de normaliser une facture.
     *
     * @authenticated
     */
    public function normalize(Invoice $invoice)
    {
        $result = $this->normalization_service->normalize($invoice->uuid);
        return successResponse('Facture normalisée avec succès');
    }

    /**
     * Régler une facture
     *
     * Ce point de terminaison permet de payer une facture.
     *
     * @authenticated
     */
    public function invoicePayment(Invoice $invoice, PaymentRequest $request)
    {
        $payment = $this->invoice_service->processInvoicePayment($invoice, $request->validated());
        return successResponse('Réglement effectué avec succès', new PaymentResource($payment));
    }

    /**
     * Annuler un paiement
     *
     * Ce point de terminaison permet d'annuler un paiement.
     *
     * @authenticated
     */
    public function cancelPayment(Payment $payment)
    {
        $payment = $this->invoice_service->cancelPayment($payment);
        return successResponse('Paiement supprimé avec succès');
    }

    /**
     * Générer une facture d'avoir
     *
     * Ce point de terminaison permet de générer une facture d'avoir.
     *
     * @authenticated
     */
    public function generateAndNormalizeCreditInvoice(Invoice $invoice)
    {
        $credit_invoice = $this->normalization_service->generateAndNormalizeCreditInvoice($invoice);
        return createdResponse('Facture d\'avoir créée avec succès', new InvoiceResource($credit_invoice));
    }

    /**
     * Générer une facture à partir d'une proforma
     *
     * Ce point de terminaison permet de générer une facture à partir d'une proforma
     *
     * @authenticated
     */
    public function createInvoiceFromProforma(Request $request, Proforma $proforma)
    {
        $validator = Validator::make($request->all(), [
            'cash_box_uuid' => ['required', 'string', 'exists:cash_boxes,uuid'],
        ], [
            'cash_box_uuid.required' => 'L\'identifiant de la caisse est obligatoire.',
            'cash_box_uuid.exists'   => 'La caisse sélectionnée n\'existe pas.'
        ]);

        $validator->validate();

        $cash_box = CashBox::where('uuid', $request->input('cash_box_uuid'))->first();

        $invoice = $this->invoice_service->createInvoiceFromProforma($proforma, $cash_box);

        return createdResponse('Facture générée avec succès', new InvoiceResource($invoice));
    }

    /**
     * Générer une facture à partir d'un bon de livraison
     *
     * Ce point de terminaison permet de générer une facture à partir d'un bon de livraison
     *
     * @authenticated
     */
    public function createInvoiceFromDeliveryNote(Request $request, DeliveryNote $delivery_note)
    {
        $validator = Validator::make($request->all(), [
            'cash_box_uuid' => ['required', 'string', 'exists:cash_boxes,uuid'],
        ], [
            'cash_box_uuid.required' => 'L\'identifiant de la caisse est obligatoire.',
            'cash_box_uuid.exists'   => 'La caisse sélectionnée n\'existe pas.'
        ]);

        $validator->validate();

        $cash_box = CashBox::where('uuid', $request->input('cash_box_uuid'))->first();

        $invoice = $this->invoice_service->createInvoiceFromDeliveryNote($delivery_note, $cash_box);

        return createdResponse('Facture générée avec succès', new InvoiceResource($invoice));
    }
}
