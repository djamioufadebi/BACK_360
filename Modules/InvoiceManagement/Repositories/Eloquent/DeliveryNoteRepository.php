<?php

namespace Modules\InvoiceManagement\Repositories\Eloquent;

use App\Traits\DynamicFilterable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\UnauthorizedException;
use Modules\ClientManagement\Entities\Client;
use Modules\InvoiceManagement\Entities\DeliveryNote;
use Modules\InvoiceManagement\Repositories\Contracts\DeliveryNoteRepoInterface;
use Modules\InvoiceManagement\Transformers\DeliveryNoteResource;

class DeliveryNoteRepository implements DeliveryNoteRepoInterface
{
    //use DynamicFilterable;

    public function getAllDeliveryNotes(Request $request)
    {
        $delivery_notes = DeliveryNote::with(['client'])->orderBy('created_at', 'desc')->get();

        // Définir la config des filtres
        // $filterConfig = [
        //     'filter_text' => [
        //         'champs' => ['num_delivery_note'], // recherche textuelle
        //     ],
        //     'filter_equals' => [
        //         'champs' => ['client_id'], // égalité
        //     ],

        //     'filter_date_interval' => [
        //         [
        //             'champ' => 'num_delivery_note',
        //             'start' => 'start_date',
        //             'end'   => 'end_date',
        //         ]
        //     ]
        // ];

       // $delivery_notes = $this->applyFiltersAndPaginate($request, $query, $filterConfig, 10);

        return $delivery_notes;
    }


    public function getClientDeliveryNotes(Request $request): AnonymousResourceCollection
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            throw new UnauthorizedException('Merci de vous authentifier');
        }

        $target = $user->target;
        if (!$target || !$target instanceof Client) {
            throw new ModelNotFoundException('Aucune information trouvée');
        }

        $client = $target;

        //$query = $client->proformas()->getQuery()->with('client');
        
        $query = $client->delivery_notes()->getQuery()->with('client');

        // $filterConfig = [
        //     'filter_text' => [
        //         // champs textuels recherchables
        //         'champs' => ['num_proforma', 'subject', 'notes'],
        //     ],
        //     'filter_equals' => [
        //         'champs' => ['status'],
        //     ],
        //     'filter_numeric_interval' => [
        //         [
        //             'champ' => 'total_amount_ht',
        //             'min'   => 'min_amount',
        //             'max'   => 'max_amount',
        //         ],
        //     ],
        //     'filter_date_interval' => [
        //         [
        //             'champ' => 'date_proforma',
        //             'start' => 'start_date',
        //             'end'   => 'end_date',
        //         ],
        //     ],
        // ];

        //$deliver_notes = $this->applyFiltersAndPaginate($request, $query, $filterConfig, 10);

        $deliver_notes = $query->paginate(10);

        return DeliveryNoteResource::collection($deliver_notes);
    }

    public function create($data): DeliveryNote
    {
        return DeliveryNote::create($data);
    }

    public function getDeliveryNoteByUuid($uuid): DeliveryNote
    {
        $deliver_note = DeliveryNote::where('uuid', $uuid);
        if (!$deliver_note) {
            throw new ModelNotFoundException("Bordereau de livraison non trouvé");
        }
        return $deliver_note;
    }

    public function getDeliveryNoteById($id): DeliveryNote
    {
        $delivery_note = DeliveryNote::find($id);
        if (!$delivery_note) {
            throw new ModelNotFoundException("Bordereau de livraison non trouvé");
        }
        return $delivery_note;
    }

    public function update(DeliveryNote $delivery_note, $new_data): bool
    {
        return $delivery_note->update($new_data);
    }

    public function delete(DeliveryNote $delivery_note): bool
    {
        return $delivery_note->delete();
    }
}
