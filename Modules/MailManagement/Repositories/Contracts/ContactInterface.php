<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Modules\MailManagement\Entities\Contact;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface ContactInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function create(array $data): Contact;
    public function update(Contact $contact, array $data): Contact;
    public function delete(Contact $contact): bool;
    public function findByUuid(string $uuid): Contact;
}
