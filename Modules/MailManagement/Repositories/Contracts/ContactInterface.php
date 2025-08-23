<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Modules\MailManagement\Entities\Contact;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface ContactInterface
{
    public function getAllContacts(Request $request): AnonymousResourceCollection;
    public function createContact(array $data);
    public function updateContact(Contact $contact, array $data);
    public function deleteContact(Contact $contact);
    public function findContactByUuid(string $uuid);
}
