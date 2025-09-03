<?php

namespace Modules\VisitorManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\VisitorManagement\Entities\AccessZone;
use Modules\VisitorManagement\Services\AccessZoneService;
use Modules\VisitorManagement\Transformers\AccessZoneResource;
use Modules\VisitorManagement\Http\Requests\AccessZone\StoreAccessZoneRequest;
use Modules\VisitorManagement\Http\Requests\AccessZone\UpdateAccessZoneRequest;

/**
 * @group Visitor Management
 * Gestion des zones d'accès
 */
class AccessZoneController extends Controller
{
    public function __construct(protected AccessZoneService $accessZone_service) {}

    /**
     * Liste des zones d'accès
     * @authenticated
     * @queryParam page integer nullable Page actuelle. Exemple: 1
     * @queryParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @queryParam search string nullable Recherche par nom ou description. Exemple: "Bureau"
     * @response 200 { "success": true, "message": "Liste des zones d'accès", "data": [...] }
     */
    public function index(Request $request)
    {
        $accessZones = $this->accessZone_service->getAll($request);
        return successResponse('Liste des zones d\'accès', AccessZoneResource::collection($accessZones));
    }

    /**
     * Créer une nouvelle zone d'accès
     * @authenticated
     * @bodyParam name string required Nom de la zone. Exemple: "Bureau Principal"
     * @bodyParam description text nullable Description. Exemple: "Zone d'accès principal"
     * @bodyParam status string nullable Statut. Exemple: "active"
     * @response 201 { "success": true, "message": "Zone d'accès créée", "data": {...} }
     */
    public function store(StoreAccessZoneRequest $request)
    {
        $accessZone = $this->accessZone_service->createZone($request->validated());
        return successResponse('Zone d\'accès créée', new AccessZoneResource($accessZone));
    }

    /**
     * Afficher une zone d'accès
     * @authenticated
     * @urlParam access_zone AccessZone required Instance de la zone d'accès.
     * @response 200 { "success": true, "message": "Détails de la zone d'accès", "data": {...} }
     */
    public function show(AccessZone $access_zone)
    {
        return successResponse('Détails de la zone d\'accès', new AccessZoneResource($access_zone));
    }

    /**
     * Mettre à jour une zone d'accès
     * @authenticated
     * @urlParam access_zone AccessZone required Instance de la zone d'accès.
     * @bodyParam name string nullable Nouveau nom. Exemple: "Bureau Principal Modifié"
     * @bodyParam description text nullable Nouvelle description. Exemple: "Zone modifiée"
     * @bodyParam status string nullable Nouveau statut. Exemple: "inactive"
     * @response 200 { "success": true, "message": "Zone d'accès mise à jour", "data": {...} }
     */
    public function update(UpdateAccessZoneRequest $request, AccessZone $access_zone)
    {
        $updatedAccessZone = $this->accessZone_service->updateZone($access_zone, $request->validated());
        return successResponse('Zone d\'accès mise à jour', new AccessZoneResource($updatedAccessZone));
    }

    /**
     * Supprimer une zone d'accès
     * @authenticated
     * @urlParam access_zone AccessZone required Instance de la zone d'accès.
     * @response 204 { "success": true, "message": "Zone d'accès supprimée" }
     */
    public function destroy(AccessZone $access_zone)
    {
        $this->accessZone_service->deleteZone($access_zone);
        return successResponse('Zone d\'accès supprimée', [], 204);
    }

    /**
     * Désactiver une zone d'accès
     * @authenticated
     * @urlParam access_zone AccessZone required Instance de la zone d'accès.
     * @response 200 { "success": true, "message": "Zone d'accès désactivée", "data": {...} }
     */
    public function disable(AccessZone $access_zone)
    {
        $disabledAccessZone = $this->accessZone_service->disableZone($access_zone);
        return successResponse('Zone d\'accès désactivée', new AccessZoneResource($disabledAccessZone));
    }
}
