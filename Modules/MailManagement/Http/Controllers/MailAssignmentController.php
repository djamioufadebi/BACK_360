<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\MailManagement\Services\MailAssignmentService;
use Modules\MailManagement\Http\Requests\MailAssignment\MailReAssignmentRequest;
use Modules\MailManagement\Transformers\MailAssignment\MailAssignmentResource;
use Modules\MailManagement\Http\Requests\MailAssignment\StoreMailAssignmentRequest;
use Modules\MailManagement\Http\Requests\MailAssignment\UpdateMailAssignmentRequest;

/**
 * @group Administrative Management - Mail Assignments
 * @subgroup Mail Management
 * Gestion des affectations
 */
class MailAssignmentController extends Controller
{
    public function __construct(protected MailAssignmentService $assignment_service) {}

    /**
     * @group Administrative Management - Mail Assignments
     * @subgroup Mail Management
     * @urlParam mail MailItem required le mail est l'instance du mail item.
     * @authenticated
     * @queryParam page integer nullable Page actuelle. Exemple: 1
     * @queryParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @queryParam search string nullable Recherche. Exemple: assignment
     * @queryParam sort string nullable Tri. Exemple: deadline
     * @queryParam order string nullable Ordre. Valeurs possibles: asc, desc. Exemple: asc
     * @response 200 { "success": true, "message": "Liste des affectations", "data": [ {"uuid": "550e8400-e29b-41d4-a716-446655440000", ...} ] }
     * @response 404 { "success": false, "message": "Aucune affectation trouvée." }
     */
    public function index(Request $request, MailItem $mail_item)
    {
        $assignments = $this->assignment_service->getAll($request, $mail_item);
        return successResponse('Liste des affectations', MailAssignmentResource::collection($assignments));
    }

    /**
     * @group Administrative Management - Mail Assignments
     * @subgroup Mail Management
     * Détails d'une affectation
     * @authenticated
     * @urlParam mail MailItem required le mail item instance.
     * @urlParam assignment MailAssignment required l'affectation instance.
     * @response 200 { "success": true, "message": "Détails de l>affectation", "data": {"uuid": "550e8400-e29b-41d4-a716-446655440000", ...} }
     */
    public function show(MailItem $mail_item, MailAssignment $assignment)
    {
        $assignment->load(['mailItem', 'assignedTo']);
        return successResponse('Détails de l>affectation', new MailAssignmentResource($assignment));
    }

    /**
     * @group Administrative Management - Mail Assignments
     * @subgroup Mail Management
     * Créer une nouvelle affectation
     * @authenticated
     * @urlParam mail MailItem required le mail item instance.
     * @bodyParam employees array nullable UUID of the user assigned. Exemple: ["550e8400-e29b-41d4-a716-446655440000"]
     * @bodyParam departments array nullable UUID of the department. Exemple: ["550e8400-e29b-41d4-a716-446655440001"]
     * @bodyParam instructions string nullable Instructions for assignment. Exemple: "Instructions"
     * @bodyParam priority string nullable Priority of assignment. Valeurs possibles: high, medium, low. Exemple: high
     * @bodyParam action string nullable Action of assignment. Valeurs possibles: read, reply, forward. Exemple: read
     * @bodyParam status string required Le statut. Valeurs possibles: pending, in_progress, completed. Exemple: pending
     * @bodyParam deadline date nullable La date limite. Exemple: 2025-09-05
     * @bodyParam remarks string nullable Les remarques. Exemple: "Remarks"
     * @bodyParam reference_code string nullable Le code de référence. Exemple: "Reference code"
     * @bodyParam mail_date date nullable La date du courrier. Exemple: 2025-09-05
     * @response 201 { "success": true, "message": "Affectation créée avec succès", "data": {"uuid": "550e8400-e29b-41d4-a716-446655440000", ...} }
     * @response 422 { "success": false, "message": "Erreur de validation", "errorsList": {...} }
     */
    public function store(StoreMailAssignmentRequest $request, MailItem $mail_item)
    {
        $assignment = $this->assignment_service->createAssignment($request->validated(), $mail_item);
        return successResponse('Courrier affecté avec succès', new MailAssignmentResource($assignment));
    }

    /**
     * @group Administrative Management - Mail Assignments
     * @subgroup Mail Management
     * Mettre à jour une affectation
     * @authenticated
     * @urlParam mail MailItem required le mail item instance.
     * @urlParam assignment MailAssignment required l'affectation instance.
     * @bodyParam employees array nullable Updated user IDs. Exemple: ["550e8400-e29b-41d4-a716-446655440000"]
     * @bodyParam departments array nullable Updated department IDs. Exemple: ["550e8400-e29b-41d4-a716-446655440001"]
     * @bodyParam status string nullable Updated status. Valeurs possibles: pending, in_progress, completed. Exemple: in_progress
     * @bodyParam deadline date nullable Updated deadline. Exemple: 2025-09-05
     * @bodyParam instructions string nullable Updated instructions. Exemple: "Instructions"
     * @bodyParam priority string nullable Updated priority. Valeurs possibles: high, medium, low. Exemple: high
     * @bodyParam action string nullable Updated action. Valeurs possibles: read, reply, forward. Exemple: read
     * @bodyParam remarks string nullable Updated remarks. Exemple: "Remarks"
     * @bodyParam reference_code string nullable Updated reference code. Exemple: "Reference code"
     * @bodyParam mail_date date nullable Updated mail date. Exemple: 2025-09-05
     * @response 200 { "success": true, "message": "Affectation mise à jour", "data": {"uuid": "550e8400-e29b-41d4-a716-446655440000", ...} }
     */
    public function update(MailItem $mail_item, MailAssignment $assignment, UpdateMailAssignmentRequest $request)
    {
        $updatedAssignment = $this->assignment_service->updateAssignment($mail_item, $assignment, $request->validated());
        $updatedAssignment->loadMissing(['mailItem', 'assignedTo']);
        return successResponse('Affectation mise à jour avec succès', new MailAssignmentResource($updatedAssignment));
    }

    /**
     * @group Administrative Management - Mail Assignments
     * @subgroup Mail Management
     * Supprimer une affectation
     * @authenticated
     * @urlParam mail MailItem required le mail item instance.
     * @urlParam assignment MailAssignment required l'affectation instance.
     * @response 204 { "success": true, "message": "Affectation supprimée" }
     */
    public function destroy(MailItem $mail_item, MailAssignment $assignment)
    {
        $this->assignment_service->deleteAssignment($mail_item, $assignment);
        return successResponse('Affectation supprimée avec succès');
    }  
    
    /**
     * @group Administrative Management - Mail Assignments
     * @subgroup Mail Management
     * Liste des affectations
     * @authenticated
     */
    public function getAllMailAssignments(Request $request)
    {
        $assignments = $this->assignment_service->getAllMailAssignments($request);
        return successResponse('Liste des affectations', MailAssignmentResource::collection($assignments));
    }

    /**
     * @group Administrative Management - Mail Assignments
     * @subgroup Mail Management
     * Reassigner une affectation
     * @authenticated
     * @urlParam mail MailItem required le mail item instance.
     * @urlParam assignment MailAssignment required l'affectation instance.
     * @response 200 { "success": true, "message": "Affectation reassignée avec succès" }
     */
    public function reassignment(MailItem $mail_item, MailAssignment $assignment, MailReAssignmentRequest $request){
        $this->assignment_service->reAssignMail($mail_item, $assignment, $request->validated());
        return successResponse('Affectation reassignée avec succès');
    }

    /**
     * @group Administrative Management - Mail Assignments
     * @subgroup Mail Management
     * Transmettre une affectation
     * @authenticated
     * @urlParam mail MailItem required le mail item instance.
     * @urlParam assignment MailAssignment required l'affectation instance.
     * @response 200 { "success": true, "message": "Affectation forwardée avec succès" }
     */
    public function forwardTreatment(MailItem $mail_item, MailAssignment $assignment){
        $this->assignment_service->forwardAssignment($assignment, $assignment->toArray());
        return successResponse('Affectation forwardée avec succès');
    }

}
