<?php

namespace Modules\ProductManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ProductManagement\Entities\SupplyRequest;
use Modules\ProductManagement\Http\Requests\Stock\SupplyRequestRequest;
use Modules\ProductManagement\Services\SupplyRequestService;
use Modules\ProductManagement\Transformers\SupplyRequestResource;

/**
 * @group Gestion des demandes d'approvisionnement
 *
 * Ces points de terminaisons permettent de gérer les demandes d'approvisionnement.
 */
class SupplyRequestController extends Controller
{
    public function __construct(protected SupplyRequestService $supply_request_service) {}

    /**
     * Obtenir toutes les demandes d'approvisionnement
     *
     * Ce point de terminaison permet d'accéder à la liste des demandes d'approvisionnement.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $supply_requests = $this->supply_request_service->getSupplyRequests($request);
        return successResponse('Liste des demandes d\'approvisionnement', SupplyRequestResource::collection($supply_requests));
    }

    /**
     * Ajouter une demande d'approvisionnement
     *
     * Ce point de terminaison permet d'ajouter une demande d'approvisionnement.
     *
     * @authenticated
     */
    public function store(SupplyRequestRequest $request)
    {
        $supply_request = $this->supply_request_service->createSupplyRequest($request->validated());
        return createdResponse('Demande approvisionnement créée avec succès', new SupplyRequestResource($supply_request));
    }

    /**
     * Obtenir la mise à jour d'une demande d'approvisionnement
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'une demande d'approvisionnement.
     *
     * @authenticated
     *
     */
    public function update(SupplyRequestRequest $request, SupplyRequest $supply_request)
    {
        $this->supply_request_service->updateSupplyRequest($supply_request, $request->validated());
        return successResponse('Demande d\'approvisionnement mis à jour avec succès');
    }

    /**
     * Obtenir le détail d'une demande d'approvisionnement
     *
     * Ce point de terminaison permet d'avoir le détail d'une demande approvisionnement.
     *
     * @authenticated
     *
     */
    public function show(SupplyRequest $supply_request)
    {
        return successResponse('Détail demande approvisionnement', new SupplyRequestResource($supply_request));
    }


    /**
     * Changer le statut d'une demande d'approvisionnement
     *
     * Ce point de terminaison permet de changer le statut d'une demande d'approvisionnement.
     *
     * @authenticated
     *
     */
    public function setSupplyRequestStatus(SupplyRequest $supply_request, Request $request)
    {
        $this->supply_request_service->setSupplyRequestStatus($supply_request, $request);
        return successResponse('Statut changé avec succès');
    }

    /**
     * Obtenir la suppression d'une demande d'approvisionnement
     *
     * Ce point de terminaison permet de supprimer une demande d'approvisionnement
     * 
     * @authenticated
     * 
     */
    public function destroy(SupplyRequest $supply_request)
    {
        $this->supply_request_service->deleteSupplyRequest($supply_request);
        return successResponse('Demande approvisionnement supprimée avec succès');
    }
}
