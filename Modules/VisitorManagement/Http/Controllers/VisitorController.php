<?php

namespace Modules\VisitorManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Http\JsonResponse;
use Modules\VisitorManagement\Entities\Visitor;
use Modules\VisitorManagement\Services\VisitorService;
use Modules\VisitorManagement\Transformers\Visit\VisitorResource;
use Modules\VisitorManagement\Http\Requests\StoreMultipleVisitorRequest;
use Modules\VisitorManagement\Http\Requests\Visitor\StoreVisitorRequest;
use Modules\VisitorManagement\Http\Requests\Visitor\UpdateVisitorRequest;


class VisitorController extends Controller
{
    public function __construct(protected VisitorService $visitor_service) {}

    /**
     * @group Visitor Management
     * Gestion des visiteurs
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
     * @group Visitor Management
     * Gestion des visiteurs
     * Créer un nouveau visiteur
     * @authenticated
     * @bodyParam full_name string required Nom complet. Exemple: "John Doe"
     * @bodyParam email string required Email. Exemple: "john@example.com"
     * @bodyParam phone string nullable Téléphone. Exemple: "123456789"
     * @bodyParam organization string nullable Organisation. Exemple: "Organization"
     * @bodyParam identity_doc_type string nullable Type de document d'identité. Exemple: "Type"
     * @bodyParam identity_number string nullable Numéro de document d'identité. Exemple: "123456789"
     * @response 201 { "success": true, "message": "Visiteur créé", "data": {...} }
     */
    public function store(StoreVisitorRequest $request)
    {
        $visitor = $this->visitor_service->createVisitor($request->validated());
        return successResponse('Visiteur créé', new VisitorResource($visitor));
    }

    /**
     * @group Visitor Management
     * Gestion des visiteurs
     * Créer plusieurs visiteurs
     * @authenticated
     * @bodyParam full_name string required Nom complet. Exemple: "John Doe"
     * @bodyParam email string required Email. Exemple: "john@example.com"
     * @bodyParam phone string nullable Téléphone. Exemple: "123456789"
     * @bodyParam organization string nullable Organisation. Exemple: "Organization"
     * @bodyParam identity_doc_type string nullable Type de document d'identité. Exemple: "Type"
     * @bodyParam identity_number string nullable Numéro de document d'identité. Exemple: "123456789"
     * @response 201 { "success": true, "message": "Visiteur créé", "data": {...} }
     */
    public function storeMultiple(StoreMultipleVisitorRequest $request) : JsonResponse
    {
        $visitors = $this->visitor_service->createMultipleVisitors($request->validated());
        return successResponse('Les Visiteurs ont été créés avec succès', VisitorResource::collection($visitors));
    }

    /**
     * @group Visitor Management
     * Gestion des visiteurs
     * Afficher un visiteur
     * @authenticated
     * @urlParam visitor Visitor required l'instance du visiteur.
     * @response 200 { "success": true, "message": "Visiteur affiché", "data": {...} }
     */
    public function show(Visitor $visitor)
    {
        return successResponse('Visiteur affiché', new VisitorResource($visitor));
    }

    /**
     * @group Visitor Management
     * Gestion des visiteurs
     * Mettre à jour un visiteur
     * @authenticated
     * @urlParam visitor Visitor required l'instance du visiteur.
     * @bodyParam full_name string required Nom complet. Exemple: "John Doe"
     * @bodyParam email string required Email. Exemple: "john@example.com"
     * @bodyParam phone string nullable Téléphone. Exemple: "123456789"
     * @bodyParam organization string nullable Organisation. Exemple: "Organization"
     * @bodyParam identity_doc_type string nullable Type de document d'identité. Exemple: "Type"
     * @bodyParam identity_number string nullable Numéro de document d'identité. Exemple: "123456789"
     * @response 200 { "success": true, "message": "Visiteur mis à jour", "data": {...} }
     */
    public function update(UpdateVisitorRequest $request, Visitor $visitor)
    {
        $visitor = $this->visitor_service->updateVisitor($visitor, $request->validated());
        return successResponse('Visiteur mis à jour', new VisitorResource($visitor));
    }

    /**
     * @group Visitor Management
     * Gestion des visiteurs
     * Supprimer un visiteur
     * @authenticated
     * @urlParam visitor Visitor required l'instance du visiteur.
     * @response 200 { "success": true, "message": "Visiteur supprimé" }
     */
    public function destroy(Visitor $visitor)
    {
        $this->visitor_service->deleteVisitor($visitor);
        return successResponse('Visiteur supprimé');
    }
}
