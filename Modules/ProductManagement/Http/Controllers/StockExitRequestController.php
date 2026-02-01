<?php

namespace Modules\ProductManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ProductManagement\Entities\StockExitRequest;
use Modules\ProductManagement\Services\StockExitRequestService;
use Modules\ProductManagement\Http\Requests\StoreStockExitRequest;
use Modules\ProductManagement\Http\Requests\UpdateStockExitRequest;
use Modules\ProductManagement\Transformers\StockExitRequestResource;
use Modules\ProductManagement\Http\Requests\ValidateStockExitRequest;
use Modules\ProductManagement\Transformers\StockExitRequestListResource;

/**
 * @group Gestion des Sorties de Stock
 *
 * Ces points de terminaisons permettent de gérer les sorties de stock.
 */
class StockExitRequestController extends Controller
{
    public function __construct(protected StockExitRequestService $stock_exit_request_service) {}

    /**
     * Obtenir toutes les demandes de sortie de stock
     *
     * Ce point de terminaison permet d'accéder à la liste des demandes de sortie de stock.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $stock_exit_requests = $this->stock_exit_request_service->getAllStockExitRequests($request);
        return successResponse('Liste des demandes de sortie de stock', $stock_exit_requests);
    }


    /**
     * Formuler une demande de sortie de stock
     *
     * Ce point de terminaison permet de formuler une demande de sortie de stock.
     * @bodyParam beneficiary_uuid string required UUID du bénéficiaire.
     * @bodyParam reason string required Motif de la demande.
     * @bodyParam project_code string required Code du projet.
     * @bodyParam beneficiary_name string|null Nom du bénéficiaire.
     * @bodyParam destination string required Destination de la demande.
     * @bodyParam status string required Statut de la demande.
     * @bodyParam store_uuid string required UUID du magasin.
     * @bodyParam destination_site_uuid string required UUID du site de destination.
     * @bodyParam rejection_reason string|null Motif de rejet de la demande.
     * @bodyParam items array required Tableau d'items de la demande.
     * @bodyParam items.*.product_uuid string required UUID du produit.
     * @bodyParam items.*.requested_quantity int required Quantité demandée.
     *
     * @authenticated
     *
     */
    public function store(StoreStockExitRequest $request)
    {
        $validated_data = $request->validated();

        $stock_exit_request = $this->stock_exit_request_service->createStockExitRequest($validated_data);

        return createdResponse('Demande de sortie de stock formulée avec succès', new StockExitRequestListResource($stock_exit_request));
    }


    /**
     * Mettre à jour une demande de sortie de stock
     *
     * Ce point de terminaison permet de mettre à jour une demande de sortie de stock.
     * @bodyParam beneficiary_uuid string required UUID du bénéficiaire.
     * @bodyParam reason string required Motif de la demande.
     * @bodyParam project_code string required Code du projet.
     * @bodyParam destination string required Destination de la demande.
     * @bodyParam status string required Statut de la demande.
     * @bodyParam rejection_reason string|null Motif de rejet de la demande.
     * @bodyParam items array required Tableau d'items de la demande.
     * @bodyParam items.*.product_uuid string required UUID du produit.
     * @bodyParam items.*.requested_quantity int required Quantité demandée.
     *
     * @authenticated
     *
     */
    public function update(UpdateStockExitRequest $request, StockExitRequest $stock_exit_request)
    {
        $stockexitrequest = $this->stock_exit_request_service->updateStockExitRequest($stock_exit_request, $request->validated());
        return successResponse('Demande de sortie de stock mise à jour avec succès', new StockExitRequestListResource($stockexitrequest));
    }


    /**
     * Obtenir une demande de sortie de stock
     *
     * Ce point de terminaison permet d'obtenir une demande de sortie de stock.
     *
     * @authenticated
     *
     */
    public function show(StockExitRequest $stock_exit_request)
    {
        $stockexitrequest = $this->stock_exit_request_service->findByUuid($stock_exit_request->uuid);
        return successResponse('Demande de sortie de stock récupérée avec succès', new StockExitRequestResource($stockexitrequest));
    }



    /**
     * Obtenir la suppression d'une demande de sortie de stock
     *
     * Ce point de terminaison permet de supprimer une demande de sortie de stock.
     *
     * @authenticated
     *
     */
    public function destroy(StockExitRequest $stock_exit_request)
    {
        $this->stock_exit_request_service->deleteStockExitRequest($stock_exit_request);
        return successResponse('Demande de sortie de stock supprimée avec succès');
    }
    
    /**
     * Valider/rejeter une demande de sortie de stock
     *
     * Ce point de terminaison permet de valider/rejeter une demande de sortie de stock.
     *
     * @bodyParam decision string optional Décision de la demande.
     * @bodyParam status string optional Statut de la demande.
     * @bodyParam rejection_reason string optional Motif de rejet.
     *
     * @authenticated
     *
     */
    public function validateStockExitRequest(StockExitRequest $stock_exit_request, ValidateStockExitRequest $request)
    {
        $stock_exit_request = $this->stock_exit_request_service->validateStockExitRequest($stock_exit_request, $request->validated());
        $custom_message = $stock_exit_request->status == 'approved' ? 'Demande de sortie de stock validée avec succès' : 'Demande de sortie de stock rejetée avec succès';
        return successResponse($custom_message, new StockExitRequestResource($stock_exit_request));
    }


    //rejectStockExitRequest
    
    /**
     * Rejeter une demande de sortie de stock
     *
     * Ce point de terminaison permet de rejeter une demande de sortie de stock.
     *
     * @authenticated
     *
     */
    public function rejectStockExitRequest(StockExitRequest $stock_exit_request, ValidateStockExitRequest $request)
    {
        $stock_exit_request = $this->stock_exit_request_service->rejectStockExitRequest($stock_exit_request, $request->validated());
        return successResponse('Demande de sortie de stock rejetée avec succès', new StockExitRequestResource($stock_exit_request));
    }
    
    /**
     * Obtenir la liste des demandes en attentes
     *
     * Ce point de terminaison permet de récupérer la liste des demandes en attentes.
     *
     * @authenticated
     *
     */
    public function getPendingStockExitRequests(Request $request)
    {
        $stock_exit_requests = $this->stock_exit_request_service->getPendingStockExitRequests($request);
        return successResponse('Demandes en attentes récupérées avec succès', StockExitRequestListResource::collection($stock_exit_requests));
    }

    /**
     * Obtenir la liste des demandes en validation
     *
     * Ce point de terminaison permet de récupérer la liste des demandes en validation.
     *
     * @authenticated
     *
     */
    public function getInValidationStockExitRequests(Request $request)
    {
        $stock_exit_requests = $this->stock_exit_request_service->getInValidationStockExitRequests($request);
        return successResponse('Demandes en validation récupérées avec succès', StockExitRequestListResource::collection($stock_exit_requests));
    }



}
