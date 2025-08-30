<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Modules\AdministrativeManagement\Entities\Message;
use Modules\AdministrativeManagement\Entities\Discussion;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;

interface MessageInterface
{
    public function allForDiscussion(Discussion $discussion, Request $request): AnonymousResourceCollection;
    public function searchMessages(Discussion $discussion, string $query): Collection;
    public function create(array $data): Message;

    public function update(Message $message, array $data): Message;

    public function findByUuid(string $uuid): Message;

    public function findById(int $id): Message;

    public function delete(Message $message): bool;

    public function markAsRead(Message $message): Message;


    public function attachFiles(Message $message, array $filePaths);
}
