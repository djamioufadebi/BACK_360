<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Modules\ClientManagement\Entities\Client;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ClientManagement\Transformers\ClientResource;
use Modules\ClientManagement\Transformers\ClientListResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Repositories\Contracts\ClientRepositoryInterface;

class ClientRepository implements ClientRepositoryInterface
{

    public function getAllClients(Request $request): AnonymousResourceCollection
    {
        $clients = Client::all();

        return ClientResource::collection($clients);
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

   
}