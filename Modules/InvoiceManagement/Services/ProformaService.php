<?php

namespace Modules\InvoiceManagement\Services;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Exceptions\BusinessRuleException;
use Modules\ClientManagement\Entities\Client;
use Modules\InvoiceManagement\Entities\Proforma;
use Modules\ClientManagement\Services\ClientService;
use Modules\ClientManagement\Repositories\Eloquent\ClientRepository;
use Modules\InvoiceManagement\Emails\ResumeProformaLinkMail;
use Modules\InvoiceManagement\Transformers\ProformaResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Modules\AccessManagement\Repositories\Eloquent\UserRepository;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Modules\InvoiceManagement\Repositories\Eloquent\ProformaRepository;

class ProformaService
{
    public function __construct(
        protected ProformaRepository $proforma_repository,
        protected UserRepository $user_repository,
        protected ClientRepository $client_repository,
        protected ClientService $client_service,
        protected InvoiceService $invoice_service
    ) {}

    public function getAllProformas(Request $request)
    {
        return $this->proforma_repository->getAllProformas($request);
    }

    public function getClientProformas(Request $request): AnonymousResourceCollection
    {
        return $this->proforma_repository->getClientProformas($request);
    }

    public function getProformaByUuid($uuid): Proforma
    {
        return $this->proforma_repository->getProformaByUuid($uuid);
    }

    public function getProformaById($id): Proforma
    {
        return $this->proforma_repository->getProformaById($id);
    }


    public function createProformaForAdmin($data)
    {
        return DB::transaction(function () use ($data) {
            $user = Auth::user();

            $client = $this->client_repository->getClientById($data['client_id']);

            $proforma_data = $this->prepareBaseProformaData($data, $client, false);

            $proforma_data['created_by'] = $user->id;

            $proforma = $this->proforma_repository->create($proforma_data);

            $totals = $this->invoice_service->calculateTotals($data['products'], 0, $data['taib'] ?? 0);

            $this->proforma_repository->update($proforma, [
                'total_amount_ht' => $totals['total_amount_ht'],
                'taxe_amount' => $totals['taxe_amount'],
                'total_amount_ttc' => $totals['total_amount_ttc'],
                'aib_amount' => $totals['aib_amount']
            ]);

            return [
                'proforma' => $proforma,
                'link' => $proforma_data['link'],
                'client' => $proforma_data['client_full_name']
            ];
        });
    }


    public function createProformaForClient($data)
    {
        return DB::transaction(function () use ($data) {
            $client = $this->client_service->findOrCreateClientForOperations($data);

            $proforma_data = $this->prepareBaseProformaData($data, $client, true);

            $proforma = $this->proforma_repository->create($proforma_data);

            $totals = $this->invoice_service->calculateTotals($data['products']);

            $this->proforma_repository->update($proforma, [
                'total_amount_ht' => $totals['total_amount_ht'],
                'taxe_amount' => $totals['taxe_amount'],
                'total_amount_ttc' => $totals['total_amount_ttc'],
                'aib_amount' => $totals['aib_amount']
            ]);

            DB::afterCommit(function () use ($proforma, $proforma_data) {
                $this->sendMailWithProformaLink($proforma, $proforma_data['link']);
            });

            return [
                'proforma' => new ProformaResource($proforma),
                'link' => $proforma_data['link'],
                'client' => $proforma_data['client_full_name']
            ];
        });
    }

    private function generateToken()
    {
        $token = Str::random(60);
        $hashed_token = hash('sha256', $token);
        return [
            'token' => $token,
            'hashed_token' => $hashed_token
        ];
    }


    private function prepareBaseProformaData($data, $client, $is_client = false)
    {
        $generated = $this->generateToken();

        $now = Carbon::now();
        $reference = $this->generatePFReference();
        $number = intval(substr($reference, 0, 3));

        $link = config('bp.frontend_url') . 'proforma-recovery/' . $generated['token'];

        return [
            'num_proforma' => $reference,
            'date_proforma' => Carbon::now(),
            'year' => $now->year,
            'number' => $number,
            'client_id' => $client->id,
            'status' => 'DRAFT',
            'discount' => $data['discount'] ?? 0,
            'delivery_cost' => $data['delivery_cost'] ?? 0,
            'total_amount_ht' => 0,
            'total_amount_ttc' => 0,
            'taxe_amount' => 0,
            'notes' => $data['notes'],
            'country' => $data['country'],
            'condition_payment' => $data['condition_payment'],
            'subject' => $data['subject'],
            'data' => $data['products'],
            'taib' => $data['taib'],
            'access_token' => $generated['hashed_token'],
            // Pour le retour et non en base
            'link' => $link,
            'client_full_name' => $client->last_name . ' ' . $client->first_name,
        ];
    }



    private function sendMailWithProformaLink(Proforma $proforma, $link)
    {
        $client_full_name = $proforma->client->last_name . ' ' . $proforma->client->first_name;
        Mail::to($proforma->client->email)
            ->queue(new ResumeProformaLinkMail($link, $client_full_name, $proforma->total_amount_ttc));
    }



    public function updateProforma(Proforma $proforma, $data): Proforma
    {
        if ($proforma->status === 'INVOICED') {
            throw new BusinessRuleException("Impossible de mettre à jour une proforma déjà facturée.");
        }

        return DB::transaction(function () use ($proforma, $data) {
            $proforma_data = $data;

            if (array_key_exists('products', $proforma_data) && is_array($proforma_data['products'])) {
                $proforma_data['data'] = $proforma_data['products'];

                $totals = $this->invoice_service->calculateTotals(
                    $proforma_data['products'],
                    $proforma_data['discount'] ?? 0,
                    $proforma_data['taib'] ?? 0
                );

                $proforma_data['total_amount_ht'] = $totals['total_amount_ht'];
                $proforma_data['taxe_amount'] = $totals['taxe_amount'];
                $proforma_data['total_amount_ttc'] = $totals['total_amount_ttc'];
                $proforma_data['aib_amount'] = $totals['aib_amount'];
            }

            $this->proforma_repository->update($proforma, $proforma_data);

            return $proforma->refresh();
        });
    }

    
    private function generatePFReference(): string
    {
        $full_year = now()->year;

        $short_year = now()->format('y');

        // Cherche le dernier numéro de l’année en cours
        $last_invoice = Proforma::where('year', $full_year)->orderByDesc('number')->first();

        $next_number = $last_invoice ? $last_invoice->number + 1 : 1;

        $number_formatted = str_pad($next_number, 3, '0', STR_PAD_LEFT);

        return "{$number_formatted}/PF/INOV/{$short_year}";
    }

    public function getProformaDataFromLink($token)
    {
        $hashed_token = hash('sha256', $token);
        $proforma = Proforma::where('access_token', $hashed_token)->first();
        // Vérifier si un enregistrement a été trouvé
        if (!$proforma) {
            throw new NotFoundHttpException('Jeton de personnalisation invalide.');
        }

        // Vérifier si le lien n'a pas expiré
        if (Carbon::now()->isAfter(Carbon::parse($proforma->token_expires_at))) {
            throw new AccessDeniedHttpException('Le lien de personnalisation a expiré.');
        }

        $this->proforma_repository->update($proforma, ['token_used_at' => Carbon::now()]);

        return $proforma;
    }


    public function deleteProforma(Proforma $proforma): bool
    {
        return $this->proforma_repository->delete($proforma);
    }
}
