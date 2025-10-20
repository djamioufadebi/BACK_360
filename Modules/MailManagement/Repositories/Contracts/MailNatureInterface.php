<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Entities\MailNature;

interface MailNatureInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function create(array $data): MailNature;
    public function update(MailNature $mail_nature, array $data): MailNature;
    public function delete(MailNature $mail_nature): bool;
    public function findByUuid(string $uuid): MailNature;
}