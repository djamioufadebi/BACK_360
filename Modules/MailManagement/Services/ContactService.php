<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\Contact;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\ContactRepository;

class ContactService
{

    public function __construct(protected ContactRepository $contact) {}

    /**
     * Get all contacts
     *
     * @return AnonymousResourceCollection
     */
    public function getAllContacts(Request $request)
    {
        return $this->contact->getAllContacts($request);
    }

    public function getContactByUuid(string $uuid): Contact
    {
        return $this->contact->findContactByUuid($uuid);
    }

    /**
     * Find contact by uuid
     *
     * @param Contact $contact
     * @return Contact
     */
    public function findContactByUuid(string $uuid): Contact
    {
        return $this->contact->findContactByUuid($uuid);
    }

    /**
     * Create contact
     *
     * @param array $data
     * @return Contact
     */
    public function createContact(array $data): Contact
    {
        return $this->contact->createContact($data);
    }

    /**
     * Update contact
     *
     * @param Contact $contact
     * @param array $data
     * @return Contact
     */
    public function updateContact(Contact $contact, array $data): Contact
    {
        return $this->contact->updateContact($contact, $data);
    }

    /**
     * Delete contact
     *
     * @param Contact $contact
     * @return void
     */
    public function deleteContact(Contact $contact)
    {
        $contact = $this->findContactByUuid($contact->uuid);

        return $this->contact->deleteContact($contact);
    }
}
