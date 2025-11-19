<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use App\Exceptions\BusinessRuleException;
use App\Traits\DynamicFilterable;
use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Log;
use Modules\ClientManagement\Entities\Client;
use Modules\ClientManagement\Repositories\Contracts\ClientRepositoryInterface;
use Modules\ClientManagement\Transformers\ClientListResource;

class ClientRepository implements ClientRepositoryInterface
{
    use DynamicQueryTrait;

    public function getAllClients(Request $request): AnonymousResourceCollection
    {
        $query = Client::query();

        // Définir la configuration des filtres
        // $filter_config = [
        //     'filter_text' => [
        //         'champs' => [
        //             'last_name',
        //             'first_name',
        //             'email',
        //             'phone1',
        //             'phone2',
        //             'address',
        //             'ifu',
        //             'rccm',
        //             'social_reason'
        //         ]
        //     ],
        //     'filter_equals' => [
        //         'champs' => [
        //             'country',
        //             'category',
        //             'status',
        //             'type_client'
        //         ]
        //     ],
        //     'filter_relation' => [
        //         'wallet' => [
        //             'balance',
        //             'num_account'
        //         ],
        //     ]
        // ];

        $query->with(['wallet.configs'])->orderBy('created_at', 'desc');

        $searchable = [
            'status',
            'last_name',
            'first_name',
            'email',
            'phone1',
            'phone2',
            'address',
            'ifu',
            'rccm',
            'social_reason',
            'country',
            'category',
            'status',
            'type_client',
            'balance',
            'num_account'
        ];
        $query = $this->applyDynamicSearch($query, $request, $searchable);
        $clients  = $this->applyDynamicPagination($query, $request, $searchable);


        return ClientListResource::collection($clients);
    }


    public function createClient($data): Client
    {
        return Client::create($data);
    }

    public function existsByEmail($email): bool
    {
        return Client::where('email', $email)->exists();
    }

    public function getClientByUuid($uuid): Client
    {
        return Client::where('uuid', $uuid)->first();
    }

    public function findByEmail($email): ?Client
    {
        return Client::where('email', $email)->first();
    }

    public function getClientById($id): Client
    {
        return Client::where('id', $id)->first();
    }

    public function updateClient($uuid, $data): Client
    {

        $client = $this->getClientByUuid($uuid);

        if (! $client) {
            throw new ModelNotFoundException('Client non trouvé');
        }
        $client->update($data);

        return $client;
    }

    public function deleteClient(Client $client): bool
    {
        return $client->delete();
    }

    public function updateType(Client $client, $type): bool
    {
        $allowed_types = ['STANDARD', 'PARTNER'];

        if (!in_array($type, $allowed_types)) {
            return false;
        }
        $client->type_client = $type;
        return $client->save();
    }

    public function updateCategory(Client $client, $category): bool
    {
        $allowed_categories = ['PERSON', 'ENTERPRISE'];

        if (!in_array($category, $allowed_categories)) {
            return false;
        }
        $client->category = $category;
        return $client->save();
    }

    public function getClientsBySegment($segment): Collection
    {
        if (!isset($segment->clients_concerned) || empty($segment->clients_concerned)) {
            throw new BusinessRuleException('Le segment doit contenir au moins un client');
        }

        $client_ids = $segment->clients_concerned;

        // Retourne une collection d'objets Client
        return Client::whereIn('id', $client_ids)->get();
    }
}
