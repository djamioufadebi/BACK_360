<?php

namespace Modules\InvoiceManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\InvoiceManagement\Entities\Proforma;
use Modules\InvoiceManagement\Http\Requests\StoreAdminProformaRequest;
use Modules\InvoiceManagement\Services\ProformaService;
use Modules\InvoiceManagement\Transformers\ProformaResource;

/**
 * @group Gestion Proformas - Admin
 *
 * Ces points de terminaisons permettent de gérer les proformas du côté des admins.
 */
class ProformaController extends Controller
{

    public function __construct(protected ProformaService $proforma_service) {}

    /**
     * Obtenir toutes les proformas
     *
     * Ce point de terminaison permet d'accéder à la liste des proformas.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $orders = $this->proforma_service->getAllProformas($request);

        return successResponse('Liste des proformas', ProformaResource::collection($orders));
    }

    /**
     * Créer une proforma
     *
     * Ce point de terminaison permet au client de générer une proforma.
     *
     */
    public function store(StoreAdminProformaRequest $request)
    {
        $data = $this->proforma_service->createProformaForAdmin($request->validated());
        return createdResponse('Proforma enregistrée avec succès', new ProformaResource($data['proforma']));
    }

    /**
     * Obtenir le détail d'une proforma
     *
     * Ce point de terminaison permet d'avoir le détail d'une proforma.
     *
     * @authenticated
     *
     */
    public function show(Proforma $proforma)
    {
        $proforma->loadMissing(['client', 'order', 'creator']);
        return successResponse('Détail proforma', new ProformaResource($proforma));
    }


    /**
     * Obtenir la mise à jour d'une proforma
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'une proforma.
     *     
     */
    public function update(Proforma $proforma, StoreAdminProformaRequest $request)
    {
        $proforma = $this->proforma_service->updateProforma($proforma, $request->validated());
        return successResponse('Proforma mise à jour avec succès', new ProformaResource($proforma));
    }

    /**
     * Obtenir la suppression d'une proforma
     *
     * Ce point de terminaison permet de supprimer une proforma.
     *
     * @authenticated
     */
    public function destroy(Proforma $proforma)
    {
        $this->proforma_service->deleteProforma($proforma);
        return successResponse('Proforma supprimée avec succès');
    }
}
