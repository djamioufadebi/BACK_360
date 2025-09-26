<?php

namespace Modules\InvoiceManagement\Repositories\Eloquent;

use App\Exceptions\BusinessRuleException;
use App\Traits\DynamicFilterable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\UnauthorizedException;
use Modules\ClientManagement\Entities\Client;
use Modules\InvoiceManagement\Entities\Proforma;
use Modules\InvoiceManagement\Repositories\Contracts\ProformaRepositoryInterface;
use Modules\InvoiceManagement\Transformers\ProformaResource;

class ProformaRepository implements ProformaRepositoryInterface
{
    //use DynamicFilterable;

    public function getAllProformas(Request $request)
    {
        $query = Proforma::query()->with(['client'])->orderBy('created_at', 'desc');

        // Définir la config des filtres
        // $filterConfig = [
        //     'filter_text' => [
        //         'champs' => ['num_proforma'], // recherche textuelle
        //     ],
        //     'filter_equals' => [
        //         'champs' => ['client_id', 'status'], // égalité
        //     ],
        //     'filter_numeric_interval' => [
        //         [
        //             'champ' => 'montant_total',
        //             'min'   => 'min_total',
        //             'max'   => 'max_total',
        //         ]
        //     ],
        //     'filter_date_interval' => [
        //         [
        //             'champ' => 'date_proforma',
        //             'start' => 'start_date',
        //             'end'   => 'end_date',
        //         ]
        //     ]
        // ];

        // Appliquer filtres + pagination via ton trait
        //$proformas = $this->applyFiltersAndPaginate($request, $query, $filterConfig, 10);

        $proformas = $query->paginate(10);

        return $proformas;
    }



    public function getClientProformas(Request $request): AnonymousResourceCollection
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

        $query = $client->proformas()->getQuery()->with('client')->orderBy('created_at', 'desc');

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

        //$proformas = $this->applyFiltersAndPaginate($request, $query, $filterConfig, 20);
        $proformas = $query->paginate(10);


        return ProformaResource::collection($proformas);
    }

    public function create($data): Proforma
    {
        return Proforma::create($data);
    }

    public function getProformaByUuid($uuid): Proforma
    {
        $proforma = Proforma::where('uuid', $uuid);
        if (!$proforma) {
            throw new ModelNotFoundException("Proforma non trouvé");
        }
        return $proforma;
    }

    public function getProformaById($id): Proforma
    {
        $proforma = Proforma::find($id);
        if (!$proforma) {
            throw new ModelNotFoundException("Proforma non trouvé");
        }
        return $proforma;
    }

    public function update(Proforma $proforma, $new_data): bool
    {
        return $proforma->update($new_data);
    }

    public function delete(Proforma $proforma): bool
    {
        if ($proforma->status === 'INVOICED') {
            throw new BusinessRuleException("Impossible de supprimer une proforma déjà facturée.");
        }
        return $proforma->delete();
    }
}
