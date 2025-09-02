<?php

namespace Modules\VisitorManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Services\VisitService;
use Modules\VisitorManagement\Transformers\Visit\VisitResource;
use Modules\VisitorManagement\Http\Requests\Visit\StoreVisitRequest;
use Modules\VisitorManagement\Http\Requests\Visit\UpdatevisitRequest;

/**
 * @group Visitor Management
 * Gestion des visites
 */
class VisitController extends Controller
{
    public function __construct(protected VisitService $visit_service) {}

    /**
     * Liste des visites
     * @authenticated
     * @queryParam page integer nullable Page actuelle. Exemple: 1
     * @queryParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @queryParam search string nullable Recherche par motif ou nom du visiteur. Exemple: "Réunion"
     * @response 200 { "success": true, "message": "Liste des visites", "data": [...] }
     */
    public function index(Request $request)
    {
        $visits = $this->visit_service->all($request);
        return successResponse('Liste des visites', VisitResource::collection($visits));
    }

    /**
     * Créer une nouvelle visite
     * @authenticated
     * @bodyParam visitor_id integer required ID du visiteur. Exemple: 1
     * @bodyParam employee_visited_id integer required ID de l'employé visité. Exemple: 1
     * @bodyParam purpose string required Motif de la visite. Exemple: "Réunion"
     * @response 201 { "success": true, "message": "Visite créée", "data": {...} }
     */
    public function store(StoreVisitRequest $request)
    {
        $visit = $this->visit_service->create($request->validated());
        return successResponse('Visite créée', new VisitResource($visit));
    }

    /**
     * Afficher une visite
     * @authenticated
     * @urlParam visit Visit required Instance de la visite.
     * @response 200 { "success": true, "message": "Détails de la visite", "data": {...} }
     */
    public function show(Visit $visit)
    {
        return successResponse('Détails de la visite', new VisitResource($visit));
    }

    /**
     * Mettre à jour une visite
     * @authenticated
     * @urlParam visit Visit required Instance de la visite.
     * @bodyParam purpose string nullable Nouveau motif. Exemple: "Réunion mise à jour"
     * @response 200 { "success": true, "message": "Visite mise à jour", "data": {...} }
     */
    public function update(UpdateVisitRequest $request, Visit $visit)
    {
        $updatedVisit = $this->visit_service->update($visit, $request->validated());
        return successResponse('Visite mise à jour', new VisitResource($updatedVisit));
    }

    /**
     * Supprimer une visite
     * @authenticated
     * @urlParam visit Visit required Instance de la visite.
     * @response 204 { "success": true, "message": "Visite supprimée" }
     */
    public function destroy(Visit $visit)
    {
        $this->visit_service->delete($visit);
        return successResponse('Visite supprimée', [], 204);
    }
}
