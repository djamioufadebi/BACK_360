<?php

namespace Modules\VisitorManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Services\VisitService;
use Modules\VisitorManagement\Transformers\Visit\VisitResource;
use Modules\VisitorManagement\Http\Requests\StoreAccessLogRequest;
use Modules\VisitorManagement\Http\Requests\UpdateAccessLogRequest;
use Modules\VisitorManagement\Http\Requests\Visit\StoreVisitRequest;
use Modules\VisitorManagement\Http\Requests\Visit\UpdatevisitRequest;

/**
 * @group Visit Management
 * Gestion des visites
 */
class VisitController extends Controller
{
    public function __construct(protected VisitService $visit_service) {}

    /**@group Visit Management
     * @authenticated
     * Liste des visites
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

    /**@group Visit Management
     * @authenticated
     * Créer une nouvelle visite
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



    /**@group Visit Managements
     * @authenticated
     * Afficher une visite
     * @urlParam visit Visit required Instance de la visite.
     * @response 200 { "success": true, "message": "Détails de la visite", "data": {...} }
     */
    public function show(Visit $visit)
    {
        $visit = $this->visit_service->findVisitById($visit->id);
        $visit->loadMissing('visitors', 'employeeVisited', 'badge', 'accessLogs');
        return successResponse('Détails de la visite', new VisitResource($visit));
    }

    /**@group Visit Management
     * @authenticated
     * Mettre à jour une visite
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

    /**@group Visit Management
     * @authenticated
     * Supprimer une visite
     * @urlParam visit Visit required Instance de la visite.
     * @response 200 { "success": true, "message": "Visite supprimée" }
     */
    public function destroy(Visit $visit)
    {
        $this->visit_service->deleteVisit($visit);
        return successResponse('La Visite a été supprimée avec succès');
    }


    /**@group Visit Management
     * @authenticated
     * Check-in d'une visite
     * @urlParam visit Visit required Instance de la visite.
     * @response 200 { "success": true, "message": "Visite check-in effectuée" }
     */
    public function checkIn(StoreAccessLogRequest $request)
    {
        $this->visit_service->checkIn($request->validated());
        $visit = $this->visit_service->findVisitById($request->validated()['visit_id']);
        return successResponse('Le check-in a été effectué avec succès', new VisitResource($visit));
    }

    /**@group Visit Management
     * @authenticated
     * Check-out d'une visite
     * @urlParam visit Visit required Instance de la visite.
     * @response 200 { "success": true, "message": "Visite check-out effectuée" }
     */
    public function checkOut(UpdateAccessLogRequest $request)
    {
        $this->visit_service->checkOut($request->validated());
        $visit = $this->visit_service->findVisitById($request->validated()['visit_id']);
        return successResponse('Le check-out a été effectué avec succès', new VisitResource($visit));
    }

    /**
     * @group Visitor Management
     * Émettre un badge pour une visite
     *
     * @authenticated
     * @urlParam visit string required L'UUID de la visite. Example: "9ff2c1b0-..."
     * @response 201 { "success": true, "message": "Badge émis avec succès", "data": {...} }
     * @response 404 { "message": "Visite non trouvée." }
     * @response 409 { "message": "Un badge a déjà été émis pour cette visite." }
     */
    public function issueBadge(Visit $visit)
    {
        $this->visit_service->issueBadge($visit);
        return successResponse('Le Badge a été émis avec succès');
    }

    /**
     * @group Visit Management
     * Exporter les visites
     *
     * @authenticated
     * @queryParam start_date string nullable Date de début. Exemple: "2025-09-01"
     * @queryParam end_date string nullable Date de fin. Exemple: "2025-09-30"
     * @response 200 {"success": true, "message": "Exportation réussie", "data": {...}}
     */
    public function export(Request $request)
    {
        $file = $this->visit_service->export($request);
        return response()->download($file)->deleteFileAfterSend(true);
    }

    /**
     * @group Visitor Management
     * Enregistrer un accès pour une visite
     *
     * @authenticated
     * @urlParam visit string required L'UUID de la visite. Example: "9ff2c1b0-..."
     * @response 201 { "success": true, "message": "Accès enregistré avec succès", "data": {...} }
     * @response 404 { "message": "Visite non trouvée." }
     */
    public function logAccess(Visit $visit, StoreAccessLogRequest $request)
    {
        $this->visit_service->logAccess($visit, $request->validated());
        return successResponse('L\'Accès a été enregistré avec succès');
    }

}
