<?php

namespace Modules\ClientManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ClientManagement\Entities\Prospecting;
use Modules\ClientManagement\Enums\ProspectingClientTypes;
use Modules\ClientManagement\Http\Requests\ProspectingRequest;
use Modules\ClientManagement\Services\ProspectingService;
use Modules\ClientManagement\Transformers\ClientTypeProspectResource;
use Modules\ClientManagement\Transformers\ProspectingResource;

/**
 * @group Gestion des Prospections
 *
 * Ces points de terminaisons permettent de gérer les prospections du côté des admins.
 */
class ProspectingController extends Controller
{
    public function __construct(protected ProspectingService $prospecting_service) {}

    /**
     * Obtenir toutes les prospections
     *
     * Ce point de terminaison permet d'accéder à la liste des prospections.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $prospectings = $this->prospecting_service->getAllProspectings($request);

        return successResponse('Liste des prospections', ProspectingResource::collection($prospectings));
    }

    /**
     * Créer une prospection
     *
     * Ce point de terminaison permet à l'employée de créer une prospection.
     *
     */
    public function store(ProspectingRequest $request)
    {
        $prospecting = $this->prospecting_service->createProspecting($request->validated());
        return createdResponse('Prospection enregistrée avec succès', new ProspectingResource($prospecting));
    }

    /**
     * Obtenir le détail d'une prospection
     *
     * Ce point de terminaison permet d'avoir le détail d'une prospection.
     *
     * @authenticated
     *
     */
    public function show(Prospecting $prospecting)
    {
        return successResponse('Détail prospection', new ProspectingResource($prospecting));
    }


    /**
     * Obtenir la mise à jour d'une prospection
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'une prospection.
     *     
     */
    public function update(Prospecting $prospecting, ProspectingRequest $request)
    {
        $prospecting = $this->prospecting_service->updateProspecting($prospecting, $request->validated());
        return successResponse('Prospection mise à jour avec succès', new ProspectingResource($prospecting));
    }

    /**
     * Obtenir la suppression d'une prospection
     *
     * Ce point de terminaison permet de supprimer une prospection.
     *
     * @authenticated
     */
    public function destroy(Prospecting $prospecting)
    {
        $this->prospecting_service->deleteProspecting($prospecting);
        return successResponse('Prospection supprimée avec succès');
    }

    /**
     * Obtenir la liste des types de client de prospection
     * 
     * Ce point de terminaison permet d'afficher les des types de client lors de la prospection.
     *
     * @authenticated
     * 
     */
    public function clientTypes()
    {
        $types = ProspectingClientTypes::toArray();

        $formatted_types = [];
        foreach ($types as $value => $label) {
            $formatted_types[] = ['value' => $value, 'label' => $label];
        }

        return successResponse('Liste des types de clients de prospection', ClientTypeProspectResource::collection($formatted_types));
    }
}
