<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Entities\ClientMessage;

interface MessageRepoInterface
{
    public function getAll(Request $request);

    public function getEmployeeMessagesSended(Request $request): AnonymousResourceCollection;

    public function create($data): ClientMessage;

    public function findByUUid($uuid): ClientMessage;

    public function findById($id): ClientMessage;

    public function update(ClientMessage $message, $data): ClientMessage;

    public function delete(ClientMessage $message): bool;

}