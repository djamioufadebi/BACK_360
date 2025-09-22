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
     * @bodyParam visitor_uuid string required UUID du visiteur. Exemple: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam employee_visited_uuid string required UUID de l'employé visité. Exemple: "550e8400-e29b-41d4-a716-446655440001"
     * @bodyParam purpose string required Motif de la visite. Exemple: "Réunion"
     * @bodyParam checkin_time datetime nullable Date et heure de l'arrivée. Exemple: "2025-09-22 11:22:17"
     * @bodyParam checkout_time datetime nullable Date et heure de la sortie. Exemple: "2025-09-22 11:22:17"
     * @bodyParam status string nullable Statut de la visite. Exemple: "En cours"
     * @response 201 { "success": true, "message": "Visite créée", "data": {...} }
     */
    public function store(StoreVisitRequest $request)
    {
        $visit = $this->visit_service->createVisit($request->validated());
        return successResponse('La Visite a été créée avec succès', new VisitResource($visit));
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
     * @bodyParam visitor_uuid string nullable UUID du visiteur. Exemple: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam employee_visited_uuid string nullable UUID de l'employé visité. Exemple: "550e8400-e29b-41d4-a716-446655440001"
     * @bodyParam purpose string nullable Motif de la visite. Exemple: "Réunion"
     * @bodyParam checkin_time datetime nullable Date et heure de l'arrivée. Exemple: "2025-09-22 11:22:17"
     * @bodyParam checkout_time datetime nullable Date et heure de la sortie. Exemple: "2025-09-22 11:22:17"
     * @bodyParam status string nullable Statut de la visite. Exemple: "En cours"
     * @response 200 { "success": true, "message": "Visite mise à jour", "data": {...} }
     */
    public function update(UpdateVisitRequest $request, Visit $visit)
    {
        $updatedVisit = $this->visit_service->updateVisit($visit, $request->validated());
        return successResponse('La Visite a été mise à jour avec succès', new VisitResource($updatedVisit));
    }

    /**
     * Supprimer une visite
     * @authenticated
     * @urlParam visit Visit required Instance de la visite.
     * @response 200 { "success": true, "message": "Visite supprimée" }
     */
    public function destroy(Visit $visit)
    {
        $this->visit_service->deleteVisit($visit);
        return successResponse('La Visite a été supprimée avec succès');
    }
}
