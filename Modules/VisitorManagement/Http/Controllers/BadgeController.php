<?php

namespace Modules\VisitorManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Services\BadgeService;
use Modules\VisitorManagement\Transformers\BadgeResource;
use Modules\VisitorManagement\Http\Requests\Badge\StoreBadgeRequest;
use Modules\VisitorManagement\Http\Requests\Badge\UpdateBadgeRequest;

/**
 * @group Badge Management
 * Gestion des badges
 */
class BadgeController extends Controller
{
    public function __construct(protected BadgeService $badge_service) {}

    /**@group Badge Management
     * @authenticated
     * Liste des badges
     * @queryParam page integer nullable Page actuelle. Exemple: 1
     * @queryParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @queryParam search string nullable Recherche par code de badge. Exemple: "B001"
     * @response 200 { "success": true, "message": "Liste des badges", "data": [...] }
     */
    public function index(Request $request)
    {
        $badges = $this->badge_service->all($request);
        return successResponse('Liste des badges', BadgeResource::collection($badges));
    }

    /**@group Badge Management
     * @authenticated
     * Créer un nouveau badge
     * @bodyParam badge_code string required Code du badge. Exemple: "B001"
     * @bodyParam assigned_to_visit_id integer required ID de la visite associée. Exemple: 1
     * @bodyParam issued_at date nullable Date d'émission. Exemple: "2025-09-02"
     * @response 201 { "success": true, "message": "Badge créé", "data": {...} }
     */
    public function store(StoreBadgeRequest $request)
    {
        $badge = $this->badge_service->createBadge($request->validated());

        return successResponse('Badge créé', new BadgeResource($badge));
    }

    /**@group Badge Management
     * @authenticated
     * Afficher un badge
     * @urlParam badge Badge required Instance du badge.
     * @response 200 { "success": true, "message": "Détails du badge", "data": {...} }
     */
    public function show(Badge $badge)
    {
        $badge = $this->badge_service->findById($badge->id);
        $badge->loadMissing('visit', 'creator', 'editor');
        return successResponse('Détails du badge', new BadgeResource($badge));
    }

    /**@group Badge Management
     * @authenticated
     * Mettre à jour un badge
     * @urlParam badge Badge required Instance du badge.
     * @bodyParam badge_code string nullable Nouveau code. Exemple: "B002"
     * @bodyParam issued_at date nullable Nouvelle date d'émission. Exemple: "2025-09-03"
     * @response 200 { "success": true, "message": "Badge mis à jour", "data": {...} }
     */
    public function update(UpdateBadgeRequest $request, Badge $badge)
    {
        $updatedBadge = $this->badge_service->updateBadge($badge, $request->validated());
        return successResponse('Badge mis à jour', new BadgeResource($updatedBadge));
    }

    /**@group Badge Management
     * @authenticated
     * Supprimer un badge
     * @urlParam badge Badge required Instance du badge.
     * @response 204 { "success": true, "message": "Badge supprimé" }
     */
    public function destroy(Badge $badge)
    {
        $this->badge_service->deleteBadge($badge);
        return successResponse('Badge supprimé');
    }

    /**@group Badge Management
     * @authenticated
     * Désactiver un badge
     * @urlParam badge Badge required Instance du badge.
     * @response 200 { "success": true, "message": "Badge désactivé" }
     */
    public function disable(Badge $badge)
    {
        $this->badge_service->disableBadge($badge);
        $custom_message = $badge->is_disabled ? "Badge désactivé" : "Badge non désactivé";
        return successResponse($custom_message);
    }

}
