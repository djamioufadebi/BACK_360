<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\AdministrativeManagement\Entities\Contact;
use Modules\AdministrativeManagement\Services\ContactService;
use Modules\AdministrativeManagement\Transformers\Contacts\ContactResource;
use Modules\AdministrativeManagement\Http\Requests\Contacts\StoreContactRequest;
use Modules\AdministrativeManagement\Http\Requests\Contacts\UpdateContactRequest;


class ContactController extends Controller
{
    protected ContactService $service;

    public function __construct(ContactService $service)
    {
        $this->service = $service;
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
     * @bodyParam address string nullable Adresse. Exemple: 123 Rue Exemple
     * @bodyParam city string nullable Ville. Exemple: Paris
     * @bodyParam country string nullable Pays. Exemple: France
     * @bodyParam notes string nullable Notes supplémentaires. Exemple: Contact principal
     * @response 201 { "success": true, "message": "Contact créé avec succès", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "full_name": "Jean Dupont", ... } }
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
     * Supprimer un contact
     * @authenticated
     * @urlParam uuid string required L'UUID du contact. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 204 { "success": true, "message": "Contact supprimé avec succès" }
     * @response 404 { "success": false, "message": "Contact non trouvé." }
     */
    public function destroy(Contact $contact)
    {
        $this->service->deleteContact($contact->uuid);
        return successResponse('Contact supprimé avec succès');
    }
}
