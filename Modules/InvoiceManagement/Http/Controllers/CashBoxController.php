<?php

namespace Modules\InvoiceManagement\Http\Controllers;


use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\InvoiceManagement\Entities\CashBox;
use Modules\InvoiceManagement\Http\Requests\CashBoxRequest;
use Modules\InvoiceManagement\Services\CashBoxService;
use Modules\InvoiceManagement\Transformers\CashBoxResource;

/**
 * @group Gestion des Caisses  
 *
 * Ces points de terminaisons permettent de gérer les caisses.
 */
class CashBoxController extends Controller
{
    public function __construct(protected CashBoxService $cash_box_service) {}

    /**
     * Obtenir toutes les caisses
     *
     * Ce point de terminaison permet d'accéder à la liste des caisses.
     *
     * @authenticated
     */
    public function index()
    {
        $cash_boxes = $this->cash_box_service->getAllCashBoxes();
        return successResponse('Liste des caisses', CashBoxResource::collection($cash_boxes));
    }

    /**
     * Ajouter une caisse
     *
     * Ce point de terminaison permet d'ajouter une caisse.
     *
     * Les types possibles sont :
     * - **FACTURATION**
     * - **STANDARD**
     * 
     * @authenticated
     *
     */
    public function store(CashBoxRequest $request)
    {
        $cash_box = $this->cash_box_service->createCashBox($request->validated());
        return createdResponse('Caisse créée avec succès', new CashBoxResource($cash_box));
    }


     /**
     * Obtenir le détail d'une caisse
     *
     * Ce point de terminaison permet d'avoir le détail d'une caisse.
     *
     * @authenticated
     *
     */
    public function show(CashBox $cash_box)
    {
        return successResponse('Détail de la caisse', new CashBoxResource($cash_box));
    }


    /**
     * Obtenir la mise à jour d'une caisse
     *
     * Ce point de terminaison permet d'avoir le détail d'une caisse.
     *
     * @authenticated
     *
     */
    public function update(CashBoxRequest $request, CashBox $cash_box)
    {
        $cash_box = $this->cash_box_service->updateCashBox($cash_box, $request->validated());
        return successResponse('Caisse mise à jour avec succès');
    }

    /**
     * Obtenir la suppression d'une caisse
     *
     * Ce point de terminaison permet de supprimer une caisse.
     *
     * @authenticated
     */
    public function destroy(CashBox $cash_box)
    {
        $this->cash_box_service->deleteCashBox($cash_box);
        return successResponse('Caisse supprimée avec succès');
    }
}
