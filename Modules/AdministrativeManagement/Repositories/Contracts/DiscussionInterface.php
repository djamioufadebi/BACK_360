<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Entities\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface DiscussionInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function create(array $data): Discussion;
    public function update(Discussion $discussion, array $data): Discussion;
    public function delete(Discussion $discussion): bool;
    public function findByUuid($uuid): Discussion;
    //public function syncEmployees(Discussion $discussion, array $data): Discussion;
    public function createMessage(Discussion $discussion, array $data): Message;
    public function attachFiles(Message $message, array $filePaths): Message;
}
