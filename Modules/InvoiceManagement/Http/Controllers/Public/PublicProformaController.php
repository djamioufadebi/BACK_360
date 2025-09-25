<?php

namespace Modules\InvoiceManagement\Http\Controllers\Public;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\InvoiceManagement\Entities\Proforma;
use Modules\InvoiceManagement\Http\Requests\StoreProformaRequest;
use Modules\InvoiceManagement\Http\Requests\UpdateProformaRequest;
use Modules\InvoiceManagement\Services\ProformaService;
use Modules\InvoiceManagement\Transformers\ProformaResource;

/**
 * @group Gestion Proformas - Public
 *
 * Ces points de terminaisons permettent de gérer les proformas du côté des clients.
 */
class PublicProformaController extends Controller
{

    public function __construct(protected ProformaService $proforma_service)
    {
        $this->middleware('auth:api')->only(['index', 'destroy']);
    }

    /**
     * Obtenir toutes les proformas d'un client
     *
     * Ce point de terminaison permet d'accéder à la liste des proformas d'un client.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $orders = $this->proforma_service->getClientProformas($request);

        return successResponse('Liste des proformas', ProformaResource::collection($orders));
    }

    /**
     * Générer une proforma
     *
     * Ce point de terminaison permet au client de générer une proforma.
     *
     */
    public function store(StoreProformaRequest $request)
    {
        $data = $this->proforma_service->createProformaForClient($request->validated());
        return createdResponse('Proforma enregistrée avec succès', $data);
    }

    /**
     * Revenir sur une proforma
     *
     * Ce point de terminaison permet au client de revenir sur sa proforma à partir du lien reçu dans le mail.
     * 
     */
    public function resumeProforma($token)
    {
        $proforma = $this->proforma_service->getProformaDataFromLink($token);
        return successResponse('Données de proforma', new ProformaResource($proforma));
    }

    /**
     * Obtenir la mise à jour d'une proforma par le client
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'une proforma par le client.
     *     
     */
    public function update(Proforma $proforma, UpdateProformaRequest $request)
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
