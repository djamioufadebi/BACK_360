<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Modules\AdministrativeManagement\Entities\Message;

interface MessageInterface
{
    public function all(array $filters = []);
    public function create(array $data): Message;

    public function findByUuid(string $uuid): Message;

    public function attachFiles(Message $message, array $filePaths);
}
