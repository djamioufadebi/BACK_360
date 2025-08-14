<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Modules\AdministrativeManagement\Entities\Discussion;

interface DiscussionInterface
{
    public function create(array $data);
    public function findByUuid(string $uuid);
    public function syncEmployees(string $discussionUuid, array $employeeIds);
    public function createMessage(string $discussionUuid, array $data);
    public function attachFiles(int $messageId, array $filePaths);
}
