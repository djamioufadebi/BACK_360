<?php

namespace Modules\VisitorManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\VisitorManagement\Entities\AccessLog;
use Modules\VisitorManagement\Services\AccessLogService;
use Modules\VisitorManagement\Transformers\AccessLogResource;
use Modules\VisitorManagement\Transformers\AccessLogListResource;
use Modules\VisitorManagement\Http\Requests\StoreAccessLogRequest;
use Modules\VisitorManagement\Http\Requests\UpdateAccessLogRequest;

/**
 * @group Access Log Management
 * Gestion des logs d'accès
 */
class AccessLogController extends Controller
{

    public function __construct(protected AccessLogService $accessLog_service) {}

    /**@group Access Log Management
     * @authenticated
     * Liste des logs d'accès
     * @queryParam page integer nullable Page actuelle. Exemple: 1
     * @queryParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @queryParam search string nullable Recherche par motif de visite ou nom de zone. Exemple: "Réunion"
     * @response 200 { "success": true, "message": "Liste des logs d'accès", "data": [...] }
     */
    public function index(Request $request)
    {
        $accessLogs = $this->accessLog_service->all($request);
        return successResponse('Liste des logs d\'accès', AccessLogResource::collection($accessLogs));
    }

    /**@group Access Log Management
     * @authenticated
     * Créer un nouveau log d'accès
     * @bodyParam visit_id integer required ID de la visite. Exemple: 1
     * @bodyParam zone_id integer required ID de la zone. Exemple: 1
     * @bodyParam accessed_at date nullable Date d'accès. Exemple: "2025-09-03 12:00:00"
     * @bodyParam authorized_by integer nullable ID de l'utilisateur autorisant. Exemple: 1
     * @response 201 { "success": true, "message": "Log d'accès créé", "data": { ... } }
     */
    public function store(StoreAccessLogRequest $request)
    {
        $accessLog = $this->accessLog_service->create($request->validated());
        return successResponse('Log d\'accès créé', new AccessLogResource($accessLog));
    }

    /**@group Access Log Management
     * @authenticated
     * Afficher un log d'accès
     * @urlParam accessLog AccessLog required Instance du log d'accès.
     * @response 200 { "success": true, "message": "Détails du log d'accès", "data": { ... } }
     */
    public function show(AccessLog $accessLog)
    {
        return successResponse('Détails du log d\'accès', new AccessLogResource($accessLog));
    }

    /**@group Access Log Management
     * @authenticated
     * Mettre à jour un log d'accès
     * @urlParam accessLog AccessLog required Instance du log d'accès.
     * @bodyParam accessed_at date nullable Nouvelle date d'accès. Exemple: "2025-09-03 13:00:00"
     * @bodyParam authorized_by integer nullable Nouvel ID de l'utilisateur autorisant. Exemple: 2
     * @response 200 { "success": true, "message": "Log d'accès mis à jour", "data": { ... } }
     */
    public function update(UpdateAccessLogRequest $request, AccessLog $accessLog)
    {
        $updatedAccessLog = $this->accessLog_service->update($accessLog, $request->validated());
        return successResponse('Log d\'accès mis à jour', new AccessLogResource($updatedAccessLog));
    }

    /**@group Access Log Management
     * @authenticated
     * Supprimer un log d'accès
     * @urlParam accessLog AccessLog required Instance du log d'accès.
     * @response 204 { "success": true, "message": "Log d'accès supprimé" }
     */
    public function destroy(AccessLog $accessLog)
    {
        $this->accessLog_service->delete($accessLog);
        return successResponse('Log d\'accès supprimé');
    }

    
    /**@group Visit Management
     * @authenticated
     * Check-in d'une visite
     * @urlParam visit Visit required Instance de la visite.
     * @response 200 { "success": true, "message": "Visite check-in effectuée" }
     */
    public function checkIn(StoreAccessLogRequest $request)
    {
        $accessLog = $this->accessLog_service->checkIn($request->validated());
        $accessLog->loadMissing( ['visit', 'zone', 'authorizedBy', 'creator', 'editor']);
        return successResponse('Le check-in a été effectué avec succès', new AccessLogListResource($accessLog));
    }

    /**@group Visit Management
     * @authenticated
     * Check-out d'une visite
     * @urlParam visit Visit required Instance de la visite.
     * @response 200 { "success": true, "message": "Visite check-out effectuée" }
     */
    public function checkOut(UpdateAccessLogRequest $request)
    {
        $accessLog = $this->accessLog_service->checkOut($request->validated());
        $accessLog->loadMissing( ['visit', 'zone', 'authorizedBy', 'creator', 'editor']);
        return successResponse('Le check-out a été effectué avec succès', new AccessLogListResource($accessLog));
    }



}
