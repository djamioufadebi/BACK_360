<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\MailManagement\Entities\MailNature;
use Modules\MailManagement\Http\Requests\StoreMailNatureRequest;
use Modules\MailManagement\Services\MailNatureService;
use Modules\MailManagement\Transformers\MailNatureResource;
use Modules\MailManagement\Http\Requests\UpdateMailNatureRequest;
use Modules\MailManagement\Repositories\Eloquent\MailNatureRepository;

/**
 * @group Administrative Management - Mail Natures
 * @subgroup Mail Management
 * Gestion des natures des courriels
 */
class MailNatureController extends Controller
{

    public function __construct(protected MailNatureService $mail_nature_service) {}
    
    /** 
     * @urlParam page integer nullable Page actuelle. Exemple: 1
     * @urlParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @urlParam search string nullable Recherche. Exemple: courriel
     * @urlParam sort string nullable Tri. Exemple: subject
     * @urlParam order string nullable Ordre. Valeurs possibles: asc, desc. Exemple: asc
     * @response 200 { "success": true, "message": "Liste des natures des courriers", "data": {...} }
     * @response 404 { "success": false, "message": "Aucune nature de courrier trouvée." }
     */
    public function index(Request $request)
    {
        $mail_natures = $this->mail_nature_service->getAllMailNatures($request);
        return successResponse('Liste des natures des courriers', MailNatureResource::collection($mail_natures));
    }

    /**
     * @authenticated
     * @urlParam uuid string required L'UUID de la nature du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Nature du courrier récupérée avec succès", "data": {...} }
     * @response 404 { "success": false, "message": "Nature du courrier non trouvée." }
     */ 
    public function show(MailNature $mail_nature)
    {
        $mail_nature = $this->mail_nature_service->getMailNatureByUuid($mail_nature->uuid);
        return successResponse('Nature du courrier récupérée avec succès', new MailNatureResource($mail_nature));
    }

    /**
     * @authenticated
     * @urlParam uuid string required L'UUID de la nature du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam code string required Code de la nature du courrier. Exemple: "IN"
     * @bodyParam name string required Nom de la nature du courrier. Exemple: "Intrant"
     * @bodyParam default_sla_hours integer required Heures SLA par défaut. Exemple: 24
     * @bodyParam is_active boolean required Actif. Exemple: true
     * @bodyParam position integer required Position. Exemple: 1
     * @bodyParam description string nullable Description. Exemple: "Nature du courrier intrant"
     * @response 200 { "success": true, "message": "Nature du courrier mise à jour avec succès", "data": {...} }
     * @response 404 { "success": false, "message": "Nature du courrier non trouvée." }
     */
    public function update(MailNature $mail_nature, UpdateMailNatureRequest $request)
    {
        $mail_nature = $this->mail_nature_service->updateMailNature($mail_nature, $request->validated());
        return successResponse('Nature du courrier mise à jour avec succès', new MailNatureResource($mail_nature));
    }

    /**
     * @authenticated
     * @bodyParam code string required Code de la nature du courrier. Exemple: "IN"
     * @bodyParam name string required Nom de la nature du courrier. Exemple: "Intrant"
     * @bodyParam default_sla_hours integer required Heures SLA par défaut. Exemple: 24
     * @bodyParam is_active boolean required Actif. Exemple: true
     * @bodyParam position integer required Position. Exemple: 1
     * @bodyParam description string nullable Description. Exemple: "Nature du courrier intrant"
     * @response 200 { "success": true, "message": "Nature du courrier créée avec succès", "data": {...} }
     * @response 422 { "success": false, "error": true, "message": "Erreur de validation", "errorsList": {...} }
     */
    public function store(StoreMailNatureRequest $request){
        $mail_nature = $this->mail_nature_service->createMailNature($request->validated());
        return successResponse('Nature du courrier créée avec succès', new MailNatureResource($mail_nature));
    }

    /**
     * @authenticated
     * @urlParam uuid string required L'UUID de la nature du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 204 { "success": true, "message": "Nature du courrier supprimée avec succès" }
     * @response 404 { "success": false, "message": "Nature du courrier non trouvée." }
     */
    public function destroy(MailNature $mail_nature)
    {
        $this->mail_nature_service->deleteMailNature($mail_nature);
        return successResponse('Nature du courrier supprimée avec succès');
    }
}
