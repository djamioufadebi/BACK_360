<?php

namespace Modules\InvoiceManagement\Services;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\BusinessRuleException;
use Modules\OrderManagement\Entities\Order;
use Modules\ClientManagement\Entities\Client;
use Modules\InvoiceManagement\Entities\Invoice;
use Modules\OrderManagement\Services\OrderService;
use Modules\ClientManagement\Services\ClientService;
use Modules\InvoiceManagement\Entities\DeliveryNote;
use Modules\ClientManagement\Repositories\Eloquent\ClientRepository;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AccessManagement\Repositories\Eloquent\UserRepository;
use Modules\InvoiceManagement\Repositories\Eloquent\DeliveryNoteRepository;

class DeliveryNoteService
{
    public function __construct(
        protected DeliveryNoteRepository $delivery_note_repository,
        protected UserRepository $user_repository,
        protected ClientRepository $client_repository,
        protected ClientService $client_service,
        protected InvoiceService $invoice_service,
        // protected OrderService $order_service
    ) {}

    public function getAllDeliveryNotes(Request $request)
    {
        return $this->delivery_note_repository->getAllDeliveryNotes($request);
    }

    public function getClientDeliveryNotes(Request $request): AnonymousResourceCollection
    {
        return $this->delivery_note_repository->getClientDeliveryNotes($request);
    }

    public function getDeliveryNotesByUuid($uuid): DeliveryNote
    {
        return $this->delivery_note_repository->getDeliveryNoteByUuid($uuid);
    }

    public function getProformaById($id): DeliveryNote
    {
        return $this->delivery_note_repository->getDeliveryNoteById($id);
    }


    public function createDeliveryNote($data)
    {

        return DB::transaction(function () use ($data) {
            $user = Auth::user();
            $now = Carbon::now();
            $reference = $this->generateDeliveryNoteReference();

            $delivery_note_data = [
                //'order_id' => $data['order_id'] ?? null,
                'client_id' => $data['client_id'],
                'num_delivery_note' => $reference,
                'delivery_note_date' => $now,
                'year' => $now->year,
                'number' => (int) substr($reference, 0, 3),
                'data' => $data['products'],
                'comment' => $data['comment'] ?? null,
                'country' => $data['country'],
                'transporter' => $data['transporter'] ?? null,
                'receiver' => $data['receiver'] ?? null,
                'created_by' => $user->id,
                'is_invoiced' => false
            ];

            $delivery_note = $this->delivery_note_repository->create($delivery_note_data);

            return $delivery_note;
        });
    }



    public function updateDeliveryNote(DeliveryNote $deliveryNote, $data)
    {
        return DB::transaction(function () use ($deliveryNote, $data) {
            $update_data = [];

            $fields = ['comment', 'transporter', 'receiver', 'delivery_note_date', 'client_id', 
            //'order_id'
            ];
            foreach ($fields as $field) {
                // On vérifie si la clé existe dans les données
                if (array_key_exists($field, $data)) {
                    $update_data[$field] = $data[$field];
                }
            }

            if (array_key_exists('products', $data)) {
                $update_data['data'] = json_encode($data['products']);
            }

            $update_data['updated_by'] = Auth::id();

            $this->delivery_note_repository->update($deliveryNote, $update_data);

            return $deliveryNote->fresh();
        });
    }


    private function generateDeliveryNoteReference(): string
    {
        $full_year = now()->year;

        $short_year = now()->format('y');

        // Cherche le dernier numéro de l’année en cours
        $last_delivery_note = DeliveryNote::where('year', $full_year)->orderByDesc('number')->first();

        $next_number = $last_delivery_note ? $last_delivery_note->number + 1 : 1;
        $number_formatted = str_pad($next_number, 3, '0', STR_PAD_LEFT);

        return "{$number_formatted}/BL/INOV/{$short_year}";
    }


    public function deleteDeliveryNote(DeliveryNote $delivery_note): bool
    {
        return $this->delivery_note_repository->delete($delivery_note);
    }

    public function createDeliveryNoteFromInvoice(Invoice $invoice)
    {
        if (!$invoice->client_id) {
            throw new BusinessRuleException("La facture doit être liée à un client.");
        }

        if ($invoice->bl_code) {
            throw new BusinessRuleException("Cette facture a déjà un bon de livraison associé.");
        }

        return DB::transaction(function () use ($invoice) {
            $products = collect($invoice->data)->map(function ($product) {
                return [
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                ];
            })->values()->all();

            $delivery_note_data = [
                //'order_id' => $invoice->order_id,
                'client_id' => $invoice->client_id,
                'num_delivery_note' => $this->generateDeliveryNoteReference(),
                'delivery_note_date' => now(),
                'year' => now()->year,
                'number' => (int) substr($this->generateDeliveryNoteReference(), 0, 3),
                'data' => $products,
                'comment' => $invoice->note,
                'country' => $invoice->country,
                'created_by' => Auth::id(),
            ];

            $delivery_note = $this->delivery_note_repository->create($delivery_note_data);

            $invoice->update(['bl_code' => $delivery_note->num_order_delivery]);

            return $delivery_note;
        });
    }
}
