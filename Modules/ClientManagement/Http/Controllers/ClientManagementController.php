<?php

namespace Modules\ClientManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ClientManagement\Entities\Client;
use Modules\ClientManagement\Http\Requests\ClientTypeRequest;
use Modules\ClientManagement\Http\Requests\StoreClientFromAdmin;
use Modules\ClientManagement\Http\Requests\UpdateClientFromAdmin;
use Modules\ClientManagement\Services\ClientService;
use Modules\ClientManagement\Transformers\ClientResource;

/**
 * @group Gestion des Clients - Admin
 *
 * Ces points de terminaisons permettent de gérer les clients.
 */
class ClientManagementController extends Controller
{
    public function __construct(protected ClientService $client_service) {}

    /**
     * Obtenir tous les clients
     *
     * Ce point de terminaison permet d'accéder à la liste des clients pour les administrateurs.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $clients = $this->client_service->getAllClients($request);
        return successResponse('Liste des clients', $clients);
    }

    /**
     * Créer un Client à partir du panneau d'dministration
     *
     * Ce point de terminaison permet de créer un Client à partir du panneau d'dministration.
     *
     * @authenticated
     * 
     */
    public function store(StoreClientFromAdmin $request)
    {
        $client = $this->client_service->storeClientFromAdminPanel($request->validated());
        return createdResponse('Client créé avec succès', new ClientResource($client));
    }

    /**
     * Obtenir la mise à jour d'un Client à partir du panneau d'dministration
     *
     * Ce point de terminaison permet de mettre à jour un Client à partir du panneau d'dministration.
     *
     * @authenticated
     * 
     */
    public function update(UpdateClientFromAdmin $request, Client $client)
    {
        $client = $this->client_service->updateClientAndUser($client, $request->validated());
        return successResponse('Client mis à jour avec succès', new ClientResource($client));
    }


    /**
     * Obtenir le détail d'un client
     *
     * Ce point de terminaison permet d'avoir le détail d'un client.
     *
     * @authenticated
     *
     */
    public function show(Client $client)
    {
        $client->loadMissing('wallet.configs', 'orders', 'proformas', 'delivery_notes', 'documents');
        return successResponse('Détail client', new ClientResource($client));
    }

    /**
     * Changer le type d'un client
     *
     * Ce point de terminaison permet de changer le type d'un client.
     * 
     * * * Les options possibles sont :
     *
     * - **PARTNER** (Partenaire)
     * - **STANDARD** (Client standard)
     *
     * @authenticated
     *
     */
    public function setClientType(ClientTypeRequest $request, Client $client)
    {
        $this->client_service->setClientType($client, $request->validated());
        return successResponse('Type client changé avec succès');
    }

    /**
     * Changer la catégorie d'un client
     *
     * Ce point de terminaison permet de changer la catégorie d'un client.
     * 
     * * Les options possibles sont :
     *
     * - **PERSON** (Personne physique)
     * - **ENTERPRISE** (Personne morale)
     *
     * @authenticated
     *
     */
    public function setClientCategory(Request $request, Client $client)
    {
        $this->client_service->setClientCategory($client, $request);
        return successResponse('Catégorie de client changée avec succès');
    }

    /**
     * Obtenir la suppression d'un client
     *
     * Ce point de terminaison permet de supprimer un client.
     *
     * @authenticated
     */
    public function destroy(Client $client)
    {
        $this->client_service->deleteClient($client);
        return successResponse('Client supprimé avec succès');
    }
}
