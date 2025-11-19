<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Entities\Message;

interface MessageRepoInterface
{
    public function getAll(Request $request);

    public function getEmployeeMessagesSended(Request $request): AnonymousResourceCollection;

    public function create($data): Message;

    public function findByUUid($uuid): Message;

    public function findById($id): Message;

    public function update(Message $message, $data): Message;

    public function delete(Message $message): bool;

}