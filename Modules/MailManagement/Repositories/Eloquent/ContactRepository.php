<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Modules\MailManagement\Entities\Contact;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\MailManagement\Repositories\Contracts\ContactInterface;
use Illuminate\Http\Request;

class ContactRepository implements ContactInterface
{
    public function all(Request $request): AnonymousResourceCollection
    {
        //orderBy desc
        $contacts = Contact::orderBy('created_at', 'desc')->get();
        return ContactResource::collection($contacts);
    }

    public function findByUuid(string $uuid): Contact
    {
        return Contact::find($uuid);
    }


    public function create(array $data): Contact
    {
        return Contact::create($data);
    }

    public function update(Contact $contact, array $data): Contact
    {
        $contact->update($data);
        return $contact;
    }

    public function delete(Contact $contact): bool
    {
        return $contact->delete();
    }
}
