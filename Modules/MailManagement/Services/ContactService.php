<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\Contact;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\ContactRepository;

class ContactService
{

    public function __construct(protected ContactRepository $contact_repository) {}

    /**
     * Get all contacts
     *
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function getAllContacts(Request $request)
    {
        return $this->contact_repository->all($request);
    }

    public function getContactByUuid(string $uuid): Contact
    {
        return $this->contact_repository->findByUuid($uuid);
    }

    /**
     * Find contact by uuid
     *
     * @param Contact $contact
     * @return Contact
     */
    public function findContactByUuid(string $uuid): Contact
    {
        return $this->contact_repository->findByUuid($uuid);
    }

    /**
     * Create contact
     *
     * @param array $data
     * @return Contact
     */
    public function createContact(array $data): Contact
    {
        return $this->contact_repository->create($data);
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
        return $this->contact_repository->update($contact, $data);
    }

    /**
     * Delete contact
     *
     * @param Contact $contact
     * @return bool
     */
    public function deleteContact(Contact $contact): bool
    {
        return $this->contact_repository->delete($contact);
    }
    
}
