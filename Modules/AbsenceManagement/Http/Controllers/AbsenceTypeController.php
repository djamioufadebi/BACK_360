<?php

namespace Modules\AbsenceManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AbsenceManagement\Entities\AbsenceType;
use Modules\AbsenceManagement\Services\AbsenceTypeService;
use Modules\AbsenceManagement\Transformers\AbsenceTypeResource;
use Modules\AbsenceManagement\Transformers\AbsenceTypeListResource;
use Modules\AbsenceManagement\Http\Requests\StoreAbsenceTypeRequest;
use Modules\AbsenceManagement\Http\Requests\UpdateAbsenceTypeRequest;

/**
 * @group HR Management - Absences
 * @subgroup Absence Types
 * Gestion des types d'absence.
 *
 * Toutes les routes utilisent le binding par UUID :
 * - Paramètre {type} = AbsenceType::where('uuid', $uuid)
 */
class AbsenceTypeController extends Controller
{
    public function __construct(protected AbsenceTypeService $absence_type_service) {}

    /**
     * Liste paginée des types d’absence
     * @authenticated
     * @queryParam search string Recherche sur name/code/description. Exemple: maladie
     * @queryParam per_page int Nombre par page (défaut: 15). Exemple: 20
     * @queryParam sort_by string Champ de tri (ex: name, code, created_at). Exemple: name
     * @queryParam sort_order string Ordre de tri (asc|desc, défaut: desc). Exemple: asc
     * @response 200 {"success":true,"message":"Types","data":[{...}]}
     */
    public function index(Request $request)
    {
        $rows = $this->absence_type_service->getAll($request);
        return successResponse('Types des absences récupérés', AbsenceTypeListResource::collection($rows));
    }

    /**
     * Créer un type d’absence
     * @authenticated
     * @bodyParam name string required Nom du type. Exemple: Congé annuel
     * @bodyParam code string required Code unique. Exemple: ANNUAL
     * @bodyParam description string nullable Description. Exemple: Congés payés annuels
     * @bodyParam requires_manager_approval boolean nullable Validation manager requise ? Exemple: true
     * @bodyParam requires_hr_approval boolean nullable Validation RH requise ? Exemple: true
     * @bodyParam justification_policy string required Politique justificatif (none|optional|required|required_after_h). Exemple: required_after_h
     * @bodyParam justification_threshold_hours integer nullable Seuil (h) si required_after_h. Exemple: 48
     * @bodyParam affects_leave_balance boolean nullable Impacte le solde de congés ? Exemple: true
     * @bodyParam allow_fraction boolean nullable Fractionnement permis ? Exemple: false
     * @bodyParam exclude_weekends boolean nullable Exclure week-ends du calcul ? Exemple: true
     * @bodyParam exclude_holidays boolean nullable Exclure jours fériés du calcul ? Exemple: true
     * @bodyParam default_duration_days integer nullable Durée par défaut (jours). Exemple: 2
     * @bodyParam max_days_per_request integer nullable Maximum jours/demande. Exemple: 30
     * @bodyParam max_days_per_year integer nullable Maximum jours/an. Exemple: 30
     * @bodyParam is_active boolean nullable Actif ? Exemple: true
     * @bodyParam metadata object nullable Métadonnées libres (JSON). Exemple: {"color":"#2f855a"}
     * @response 201 {"success":true,"message":"Type créé","data":{...}}
     */
    public function store(StoreAbsenceTypeRequest $request)
    {
        $type = $this->absence_type_service->createType($request->validated());
        return createdResponse('Type d\'absence créé avec succès', new AbsenceTypeResource($type));
    }

    /**
     * Détail d’un type d’absence
     * @authenticated
     * @urlParam type string required UUID du type. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 {"success":true,"message":"Type","data":{...}}
     * @response 404 {"success":false,"message":"Type non trouvé."}
     */
    public function show(AbsenceType $type)
    {
        $type = $this->absence_type_service->findById($type->id);
        return successResponse('Type récupéré', new AbsenceTypeResource($type));
    }

    /**
     * Mettre à jour un type d’absence
     * @authenticated
     * @urlParam type string required UUID du type. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam name string nullable Nom du type. Exemple: Congé annuel
     * @bodyParam code string nullable Code unique. Exemple: ANNUAL
     * @bodyParam description string nullable Description. Exemple: Congés payés annuels
     * @bodyParam requires_manager_approval boolean nullable Exemple: true
     * @bodyParam requires_hr_approval boolean nullable Exemple: true
     * @bodyParam justification_policy string nullable none|optional|required|required_after_h
     * @bodyParam justification_threshold_hours integer nullable Exemple: 48
     * @bodyParam affects_leave_balance boolean nullable Exemple: true
     * @bodyParam allow_fraction boolean nullable Exemple: false
     * @bodyParam exclude_weekends boolean nullable Exemple: true
     * @bodyParam exclude_holidays boolean nullable Exemple: true
     * @bodyParam default_duration_days integer nullable Exemple: 2
     * @bodyParam max_days_per_request integer nullable Exemple: 30
     * @bodyParam max_days_per_year integer nullable Exemple: 30
     * @bodyParam is_active boolean nullable Exemple: true
     * @bodyParam metadata object nullable Exemple: {"color":"#2f855a"}
     * @response 200 {"success":true,"message":"Type mis à jour","data":{...}}
     */
    public function update(AbsenceType $type, UpdateAbsenceTypeRequest $request)
    {
        $type = $this->absence_type_service->updateType($type, $request->validated());
        return successResponse('Type d\'absence mis à jour', new AbsenceTypeResource($type));
    }

    /**
     * Supprimer un type d’absence
     * @authenticated
     * @urlParam type string required UUID du type. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 {"success":true,"message":"Type supprimé"}
     * @response 404 {"success":false,"message":"Type non trouvé."}
     */
    public function destroy(AbsenceType $type)
    {
        $this->absence_type_service->deleteType($type);
        return successResponse('Type d\'absence supprimé');
    }

    
    /**
     * Activer/désactiver un type d'absence
     * @authenticated
     * @urlParam type string required UUID du type. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 {"success":true,"message":"Type mis à jour","data":{...}}
     */
    public function activate(AbsenceType $type)
    {
        $type = $this->absence_type_service->toggleTypeActive($type);
        return successResponse('Type d\'absence mis à jour', new AbsenceTypeResource($type));
    }
    
}
