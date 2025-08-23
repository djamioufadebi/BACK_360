<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Modules\MailManagement\Entities\MailItem;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MailInterface
{
    public function getAllMails(Request $request): AnonymousResourceCollection;
    public function createMail(array $data);
    public function updateMail(MailItem $mail, array $data);
    public function deleteMail(MailItem $mail);
    public function findMailByUuid(string $uuid);
}
