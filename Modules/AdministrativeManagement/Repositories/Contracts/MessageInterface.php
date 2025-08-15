<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Modules\AdministrativeManagement\Entities\Message;

interface MessageInterface
{
    public function getAll(array $filters = []);
    public function create(array $data);
    public function findByUuid(string $uuid);
    public function attachFiles(int $messageId, array $filePaths);
}
