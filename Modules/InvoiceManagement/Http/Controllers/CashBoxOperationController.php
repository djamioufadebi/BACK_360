<?php

namespace Modules\InvoiceManagement\Http\Controllers;


use Illuminate\Routing\Controller;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Entities\CashBoxOperation;
use Modules\InvoiceManagement\Http\Requests\CashBoxOperationRequest;
use Modules\InvoiceManagement\Services\CashBoxOperationService;
use Modules\InvoiceManagement\Transformers\CashBoxOperationResource;

/**
 * @group Gestion des Opérations de caisse  
 *
 * Ces points de terminaisons permettent de gérer les opérations de caisse.
 */
class CashBoxOperationController extends Controller
{
    public function __construct(protected CashBoxOperationService $cash_box_operation_service) {}

    /**
     * Obtenir les opération de caisses
     *
     * Ce point de terminaison permet d'accéder à la liste des opération de caisses.
     *
     * @authenticated
     */
    public function index(CashBox $cash_box)
    {
        $cash_box_operations = $this->cash_box_operation_service->getCashBoxOperations($cash_box);
        return successResponse('Liste des opérations de caisse', CashBoxOperationResource::collection($cash_box_operations));
    }


    public function store(CashBox $cash_box, CashBoxOperationRequest $request)
    {
        $cash_box_operation = $this->cash_box_operation_service->createCashBoxOperation($cash_box, $request->validated());
        return createdResponse('Oprétaion de caisse créée avec succès', new CashBoxOperationResource($cash_box_operation));
    }


    /**
     * Obtenir la suppression d'une opération de caisse
     *
     * Ce point de terminaison permet de supprimer une opération de caisse.
     *
     * @authenticated
     */
    public function destroy(CashBox $cash_box, CashBoxOperation $cash_box_operation)
    {
        $this->cash_box_operation_service->deleteCashBoxOperation($cash_box_operation);
        return successResponse('Oprétaion de caisse supprimée avec succès');
    }
}
