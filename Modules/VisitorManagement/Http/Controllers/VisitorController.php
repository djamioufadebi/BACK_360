<?php

namespace Modules\VisitorManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\VisitorManagement\Services\VisitorService;
use Modules\VisitorManagement\Http\Requests\Visitor\StoreVisitorRequest;
use Modules\VisitorManagement\Http\Requests\Visitor\UpdateVisitorRequest;
use Modules\VisitorManagement\Transformers\Visit\VisitorResource;

/**
 * @group Visitor Management
 * Gestion des visiteurs
 */
class VisitorController extends Controller
{
    public function __construct(protected VisitorService $visitor_service) {}

    /**
     * Liste des visiteurs
     * @authenticated
     * @queryParam page integer nullable Page actuelle. Exemple: 1
     * @queryParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @queryParam search string nullable Recherche par nom ou email. Exemple: "John"
     * @response 200 { "success": true, "message": "Liste des visiteurs", "data": [...] }
     */
    public function index(Request $request)
    {
        $visitors = $this->visitor_service->all($request);
        return successResponse('Liste des visiteurs', VisitorResource::collection($visitors));
    }

    /**
     * Créer un nouveau visiteur
     * @authenticated
     * @bodyParam full_name string required Nom complet. Exemple: "John Doe"
     * @bodyParam email string required Email. Exemple: "john@example.com"
     * @response 201 { "success": true, "message": "Visiteur créé", "data": {...} }
     */
    public function store(StoreVisitorRequest $request)
    {
        $visitor = $this->visitor_service->create($request->validated());
        return successResponse('Visiteur créé', new VisitorResource($visitor));
    }

    /**
     * Afficher un visiteur
     * @authenticated
     */
    public function show(int $id)
    {
        $visitor = $this->visitor_service->findById($id);
        return successResponse('Visiteur affiché', new VisitorResource($visitor));
    }

    /**
     * Mettre à jour un visiteur
     * @authenticated
     */
    public function update(UpdateVisitorRequest $request, int $id)
    {
        $visitor = $this->visitor_service->update($this->visitor_service->findById($id), $request->validated());
        return successResponse('Visiteur mis à jour', new VisitorResource($visitor));
    }

    /**
     * Supprimer un visiteur
     * @authenticated
     */
    public function destroy(int $id)
    {
        $this->visitor_service->delete($this->visitor_service->findById($id));
        return successResponse('Visiteur supprimé');
    }
}
