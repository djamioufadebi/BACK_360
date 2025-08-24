<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Modules\AdministrativeManagement\Entities\Discussion;
use Modules\AdministrativeManagement\Entities\Message;

interface DiscussionInterface
{
    public function create(array $data): Discussion;
    public function findByUuid($uuid): Discussion;
    public function syncEmployees(Discussion $discussion, array $employeeIds);
    public function createMessage(Discussion $discussion, array $data): Message;
    public function attachFiles(Message $message, array $filePaths);
}
