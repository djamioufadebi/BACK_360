<?php

namespace Modules\InvoiceManagement\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Exceptions\BusinessRuleException;
use App\Exceptions\NormalizationException;
use Modules\InvoiceManagement\Entities\Invoice;
use Modules\ProductManagement\Entities\Product;
use Modules\InvoiceManagement\Entities\InvoicesMecef;
use Modules\InvoiceManagement\Repositories\Eloquent\InvoiceRepository;

class NormalizationService
{
    public function __construct(
        protected InvoiceRepository $invoice_repository,
        protected InvoiceService $invoice_service
    ) {}

    private function getEmcefApiUrl(string $path = ''): string
    {
        return config('bp.emcef_invoice_api_url') . '/api/invoice/' . $path;
    }

    private function getEmcefToken(): string
    {
        return config('bp.emecef_api_token');
    }

    private function getEntrepriseIfu(): string
    {
        return config('bp.entreprise_ifu');
    }

    public function normalize($uuid)
    {
        $invoice = $this->getInvoiceForNormalization($uuid);
        $emcef_data = $this->prepareEmcefData($invoice);
        $emcef_response = $this->sendInvoiceToEmcef($emcef_data);
        $confirm_data = $this->confirmEmcefInvoice($emcef_response['uid']);

        $this->saveNormalizationData($invoice, $confirm_data, 'FV');
    }

    private function getInvoiceForNormalization($uuid, $type_invoice = 'FV'): Invoice
    {
        $invoice = Invoice::with(['client', 'creator', 'emecef_detail'])->where('uuid', $uuid)->first();

        if (!$invoice) {
            throw new NormalizationException('La facture n\'a pas été trouvée.');
        }

        // Vérification dans la nouvelle table de normalisation
        if ($invoice->is_normalize && $type_invoice === 'FV') {
            throw new NormalizationException('Cette facture a déjà été normalisée.');
        }

        if (empty($invoice->data)) {
            throw new NormalizationException('Aucun article n\'a été associé à la facture.');
        }
        if (!$invoice->creator) {
            throw new NormalizationException('Aucun opérateur n\'est associé à la facture.');
        }
        return $invoice;
    }


    public function generateAndNormalizeCreditInvoice($original_invoice)
    {
        // Récupérer la facture originale à partir de son UUID
        $original_invoice = $this->getInvoiceForNormalization($original_invoice->uuid, 'FA');

        // On ne peut pas générer un avoir sur un avoir
        if ($original_invoice->is_avoir) {
            throw new BusinessRuleException('Une facture d\'avoir a été déjà générée pour cette facture.');
        }

        // La facture originale doit être normalisée
        if (!$original_invoice->is_normalize) {
            throw new BusinessRuleException('La facture originale doit être normalisée avant de générer une facture d\'avoir.');
        }

        // Préparer les données de l'avoir pour l'API de normalisation 
        $emcef_data = $this->prepareEmcefData($original_invoice, 'FA');

        // Envoyer les données de l'avoir à l'API
        $emcef_response = $this->sendInvoiceToEmcef($emcef_data);

        // Confirmer l'avoir avec l'API
        $confirm_data = $this->confirmEmcefInvoice($emcef_response['uid']);

        // Créer une nouvelle facture d'avoir basée sur l'originale
        $credit_invoice = $this->createCreditInvoice($original_invoice);

        // Enregistrer les données de normalisation pour la nouvelle facture d'avoir
        $this->saveNormalizationData($credit_invoice, $confirm_data, 'FA');

        return $credit_invoice;
    }

    private function prepareEmcefData(Invoice $invoice, $type_invoice = 'FV'): array
    {
        $aib = null;
        if ($invoice->aib_amount > 0 && $invoice->taib == 0.01) {
            $aib = "A";
        }
        if ($invoice->aib_amount > 0 && $invoice->taib == 0.05) {
            $aib = "B";
        }

        $type = $type_invoice;
        // FA pour Facture Avoir
        $reference = $type_invoice === 'FA' ? $invoice?->emecef_detail->emcef_codeMECeFDGI : $invoice->num_invoice;

        if ($type_invoice === 'FA' && !$reference) {
            throw new NormalizationException('La référence de la facture originale est vide ou incorrecte.');
        }
        $products_data = collect($invoice->data ?? []);

        $product_ids = $products_data->pluck('product_id')->filter()->unique();

        $products = Product::whereIn('id', $product_ids)->get()->keyBy('id');

        $items = $products_data->map(function ($item) use ($products) {
            $product_id = $item['product_id'] ?? null;
            $product_name = 'Nom inconnu';

            if ($product_id && $products->has($product_id)) {
                $product_name = $products[$product_id]->name;
            }

            return [
                'code' => $products[$product_id]->reference,
                'name' => $product_name,
                'price' => (int) ($item['unit_price'] ?? 0),
                'quantity' => (int) ($item['quantity'] ?? 0),
                'taxGroup' => $products[$product_id]->group_tax,
                "taxSpecific" => 0,
                "originalPrice" => 0,
            ];
        })->toArray();

        return [
            "ifu" => $this->getEntrepriseIfu(),
            "aib" => $aib,
            "type" => $type,
            "items" => $items,
            "client" => [
                "ifu" => $invoice->client?->ifu,
                "name" => $invoice->client?->social_reason ? $invoice->client?->social_reason : $invoice->client?->last_name . ' ' . $invoice->client?->first_name,
                "contact" => $invoice->client?->email,
                "address" => $invoice->client?->address,
            ],
            "operator" => [
                "id" => (string) $invoice->creator->id,
                "name" => $invoice->creator->last_name . ' ' . $invoice->creator->first_name
            ],
            "payment" => [
                ["name" => $invoice->payment_method, "amount" => (int) $invoice->total_amount_ttc]
            ],
            "reference" => $type === 'FV' ? '' : $reference
        ];
    }

    private function createCreditInvoice(Invoice $original_invoice): Invoice
    {

        return DB::transaction(function () use ($original_invoice) {

            $original_invoice_attributes = collect($original_invoice->getAttributes())
                ->except([
                    'id',
                    'is_normalize',
                    'is_avoir',
                    'invoice_date',
                    'is_archived',
                    'created_at',
                    'updated_at',
                    'created_by',
                    'total_amount_ht',
                    'taxe_amount',
                    'total_amount_ttc',
                    'aib_amount',
                ]);

            if (is_string($original_invoice_attributes['data'])) {
                // On décode avant d'enregistrer
                $original_invoice_attributes['data'] = json_decode($original_invoice_attributes['data'], true);
            }

            $credit_invoice_data = [
                ...$original_invoice_attributes,
                'invoice_date' => Carbon::now(),
                'num_invoice' => 'FA-' . $original_invoice->num_invoice,
                'total_amount_ht' => -($original_invoice->total_amount_ht ?? 0),
                'taxe_amount' => - ($original_invoice->taxe_amount ?? 0),
                'total_amount_ttc' => - ($original_invoice->total_amount_ttc ?? 0),
                'aib_amount' => - ($original_invoice->aib_amount ?? 0),
                'created_by' => auth()->id(),
            ];

            $credit_invoice = $this->invoice_repository->create($credit_invoice_data);

            $this->invoice_repository->update($original_invoice, ['is_avoir' => true]);

            return $credit_invoice;
        });
    }

    private function sendInvoiceToEmcef($request_data): array
    {
        // Log::info("(EMCEF) Request payload: " . json_encode($request_data));
        $url = $this->getEmcefApiUrl();
        $token = $this->getEmcefToken();
        $response = Http::withToken($token)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post($url, $request_data);
        // Log::info("(888 EMCEF) Response received: " . $response->body());

        $this->handleEmcefResponse($response);
        return $response->json();
    }

    private function confirmEmcefInvoice($uid)
    {
        $url = $this->getEmcefApiUrl($uid . '/confirm');
        $token = $this->getEmcefToken();
        //Log::info("(EMCEF) Sending request to (PUT) " . $url);

        // Corps de la requête avec les données requises
        $request_body = [
            "UID" => $uid,
            "ACTION" => "confirm",
        ];

        $response = Http::withToken($token)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->put($url, $request_body);

        return $this->handleEmcefResponse($response);
    }


    private function handleEmcefResponse($response)
    {
        if (!$response->successful()) {
            Log::error("EMCEF API ERROR: " . $response->body());
            throw new NormalizationException('Impossible de contacter le service de normalisation en ce moment. Veuillez réessayer plus tard');
        }

        $json_response = $response->json();

        if (isset($json_response["errorCode"])) {
            Log::error("EMCEF API ERROR: " . $json_response["errorDesc"]);
            throw new NormalizationException($json_response["errorDesc"]);
        }

        return $json_response;
    }

    private function saveNormalizationData(Invoice $invoice, array $emcef_response, $type_invoice): void
    {
        DB::transaction(function () use ($invoice, $emcef_response, $type_invoice) {
            if ($type_invoice === 'FV') {
                $this->invoice_repository->update($invoice, [
                    'is_normalize' => true,
                    'register_at' => Carbon::now()
                ]);
            }

            if ($type_invoice === 'FA') {
                $this->invoice_repository->update($invoice, [
                    'is_normalize' => true,
                    'is_avoir' => true,
                    'register_at' => Carbon::now()
                ]);
            }

            InvoicesMecef::create([
                'invoice_id' => $invoice->id,
                'emcef_qrCode' => $emcef_response['qrCode'],
                'emcef_dateTime' => $emcef_response['dateTime'],
                'emcef_codeMECeFDGI' => $emcef_response['codeMECeFDGI'],
                'emcef_counters' => $emcef_response['counters'] ?? null,
                'emcef_nim' => $emcef_response['nim'] ?? null,
            ]);
        });
    }
}
