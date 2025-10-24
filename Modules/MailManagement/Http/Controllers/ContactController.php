<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Services\ContactService;
use Modules\MailManagement\Transformers\Contact\ContactResource;
use Modules\MailManagement\Http\Requests\Contact\StoreContactRequest;
use Modules\MailManagement\Http\Requests\Contact\UpdateContactRequest;

class ContactController extends Controller
{
    public function __construct(protected ContactService $service) {}


    /**
     * @group Administration - Contacts
     * @subgroup Gestion des contacts
     * Liste des contacts
     * @authenticated
     * @response 200 { "success": true, "message": "Liste des contacts", "data": { "contacts": [ {...}, {...} ], "meta": {...} } }
     */
    public function index()
    {
        $contacts = $this->service->getAllContacts(request());
        return successResponse('Liste des contacts', $contacts);
    }



    /**
     * @group Administration - Contacts
     * @subgroup Gestion des contacts
     * Créer un nouveau contact
     * @authenticated
     * @bodyParam full_name string required Nom complet du contact. Exemple: Jean Dupont
     * @bodyParam type string required Type de contact. Exemple: employee
     * @bodyParam function string nullable Fonction du contact. Exemple: Manager
     * @bodyParam organization string nullable Organisation. Exemple: xAI
     * @bodyParam phone string nullable Numéro de téléphone. Exemple: +123456789
     * @bodyParam email string nullable Adresse email. Exemple: jean.dupont@xai.com
     * @bodyParam type_client string nullable Type de client. Exemple: client
     * @bodyParam ifu string nullable IFU. Exemple: 123456789
     * @bodyParam rccm string nullable RCCM. Exemple: 123456789
     * @bodyParam social_reason string nullable Raison sociale. Exemple: xAI
     * @bodyParam address string nullable Adresse. Exemple: 123 Rue Exemple
     * @bodyParam city string nullable Ville. Exemple: Paris
     * @bodyParam phone2 string nullable Numéro de téléphone 2. Exemple: +123456789
     * @bodyParam phone3 string nullable Numéro de téléphone 3. Exemple: +123456789
     * @bodyParam country string nullable Pays. Exemple: France
     * @bodyParam notes string nullable Notes supplémentaires. Exemple: Contact principal
     * @response 201 { "success": true, "message": "Contact créé avec succès", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "full_name": "Jean Dupont", "type": "employee", "function": "Manager", "organization": "xAI", "phone": "+123456789", "email": "jean.dupont@xai.com", "address": "123 Rue Exemple", "city": "Paris", "country": "France", "notes": "Contact principal" } }
     * @response 422 { "success": false, "error": true, "message": "Erreur de validation", "errorsList": {...} }
     */
    public function store(StoreContactRequest $request)
    {
        $contact = $this->service->createContact($request->validated());
        return successResponse('Contact créé avec succès', new ContactResource($contact));
    }

    /**
     * @group Administration - Contacts
     * @subgroup Gestion des contacts
     * Mettre à jour un contact
     * @authenticated
     * @urlParam uuid string required L'UUID du contact. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam full_name string required Nom complet du contact. Exemple: Jean Dupont
     * @bodyParam type string required Type de contact. Exemple: employee
     * @bodyParam function string nullable Fonction du contact. Exemple: Manager
     * @bodyParam organization string nullable Organisation. Exemple: xAI
     * @bodyParam phone string nullable Numéro de téléphone. Exemple: +123456789
     * @bodyParam email string nullable Adresse email. Exemple: jean.dupont@xai.com
     * @bodyParam type_client string nullable Type de client. Exemple: client
     * @bodyParam ifu string nullable IFU. Exemple: 123456789
     * @bodyParam rccm string nullable RCCM. Exemple: 123456789
     * @bodyParam social_reason string nullable Raison sociale. Exemple: xAI
     * @bodyParam address string nullable Adresse. Exemple: 123 Rue Exemple
     * @bodyParam city string nullable Ville. Exemple: Paris
     * @bodyParam phone2 string nullable Numéro de téléphone 2. Exemple: +123456789
     * @bodyParam phone3 string nullable Numéro de téléphone 3. Exemple: +123456789
     * @bodyParam country string nullable Pays. Exemple: France
     * @bodyParam notes string nullable Notes supplémentaires. Exemple: Contact principal
     * @response 200 { "success": true, "message": "Contact mis à jour avec succès", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "full_name": "Jean Dupont", "type": "employee", "function": "Manager", "organization": "xAI", "phone": "+123456789", "email": "jean.dupont@xai.com", "address": "123 Rue Exemple", "city": "Paris", "country": "France", "notes": "Contact principal" } }
     * @response 404 { "success": false, "message": "Contact non trouvé." }
     * @response 422 { "success": false, "error": true, "message": "Erreur de validation", "errorsList": {...} }
     */
    public function update(Contact $contact, UpdateContactRequest $request)
    {
        $contact = $this->service->updateContact($contact, $request->validated());
        return successResponse('Contact mis à jour avec succès', new ContactResource($contact));
    }

    /**
     * @group Administration - Contacts
     * @subgroup Gestion des contacts
     * Afficher un contact
     * @authenticated
     * @urlParam uuid string required L'UUID du contact. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Contact trouvé avec succès", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "full_name": "Jean Dupont", "type": "employee", "function": "Manager", "organization": "xAI", "phone": "+123456789", "email": "jean.dupont@xai.com", "address": "123 Rue Exemple", "city": "Paris", "country": "France", "notes": "Contact principal" } }
     * @response 404 { "success": false, "message": "Contact non trouvé." }
     */
    public function show(Contact $contact)
    {
        $contact = $this->service->getContactByUuid($contact->uuid);
        return successResponse('Contact trouvé avec succès', new ContactResource($contact));
    }


    /**
     * @group Administration - Contacts
     * @subgroup Gestion des contacts
     * Supprimer un contact
     * @authenticated
     * @urlParam uuid string required L'UUID du contact. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 204 { "success": true, "message": "Contact supprimé avec succès" }
     * @response 404 { "success": false, "message": "Contact non trouvé." }
     */
    public function destroy(Contact $contact)
    {
        $this->service->deleteContact($contact);
        return successResponse('Contact supprimé avec succès');
    }
}
