<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Entities\Client;

interface ClientRepositoryInterface
{
    public function getAllClients(Request $request): AnonymousResourceCollection;

    public function getClientByUuid($uuid): Client;

    public function getClientById($id): Client;

    public function createClient($data): Client;

    public function existsByEmail($email): bool;

    public function findByEmail($email): ?Client;

    public function updateClient($id, $data): Client;

    public function deleteClient(Client $client): bool;

    public function updateType(Client $client, $type): bool;

    public function getClientsBySegment($segment): Collection;

}
