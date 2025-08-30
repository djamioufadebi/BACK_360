<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Services\MailAssignmentService;
use Modules\MailManagement\Transformers\MailAssignment\MailAssignmentResource;
use Modules\MailManagement\Http\Requests\MailAssignment\StoreMailAssignmentRequest;
use Modules\MailManagement\Http\Requests\MailAssignment\UpdateMailAssignmentRequest;

class MailAssignmentController extends Controller
{
    public function __construct(protected MailAssignmentService $service) {}

    /**
     * Liste des affectations
     * @authenticated
     * @queryParam page integer nullable Page actuelle. Exemple: 1
     * @queryParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @queryParam search string nullable Recherche. Exemple: assignment
     * @queryParam sort string nullable Tri. Exemple: deadline
     * @queryParam order string nullable Ordre. Valeurs possibles: asc, desc. Exemple: asc
     * @response 200 { "success": true, "message": "Liste des affectations", "data": [...] }
     * @response 404 { "success": false, "message": "Aucune affectation trouvée." }
     */
    public function index(Request $request)
    {
        $assignments = $this->service->getAll($request);
        return successResponse('Liste des affectations', MailAssignmentResource::collection($assignments));
    }

    /**
     * Détails d'une affectation
     * @authenticated
     * @urlParam mail MailItem required The mail item instance.
     * @urlParam assignment MailAssignment required The mail assignment instance.
     * @response 200 { "success": true, "message": "Détails de l>affectation", "data": {...} }
     */
    public function show(MailItem $mail, MailAssignment $assignment)
    {
        return successResponse('Détails de l>affectation', new MailAssignmentResource($assignment));
    }

    /**
     * Créer une nouvelle affectation
     * @authenticated
     * @bodyParam mail_id integer required ID of the mail item. Exemple: 1
     * @bodyParam assigned_to integer required ID of the user assigned. Exemple: 1
     * @bodyParam status string required Status of assignment. Valeurs possibles: pending, in_progress, completed. Exemple: pending
     * @bodyParam deadline date nullable Deadline for assignment. Exemple: 2025-09-05
     * @response 201 { "success": true, "message": "Affectation créée avec succès", "data": {...} }
     * @response 422 { "success": false, "message": "Erreur de validation", "errorsList": {...} }
     */
    public function store(StoreMailAssignmentRequest $request, MailItem $mail)
    {
        $assignment = $this->service->createAssignment($request->validated(), $mail);
        return successResponse('Affectation créée avec succès', new MailAssignmentResource($assignment));
    }

    /**
     * Mettre à jour une affectation
     * @authenticated
     * @urlParam mail MailItem required The mail item instance.
     * @urlParam assignment MailAssignment required The mail assignment instance.
     * @bodyParam assigned_to integer nullable Updated user ID. Exemple: 1
     * @bodyParam status string nullable Updated status. Valeurs possibles: pending, in_progress, completed. Exemple: in_progress
     * @bodyParam deadline date nullable Updated deadline. Exemple: 2025-09-05
     * @response 200 { "success": true, "message": "Affectation mise à jour", "data": {...} }
     */
    public function update(MailItem $mail, MailAssignment $assignment, UpdateMailAssignmentRequest $request)
    {
        $updatedAssignment = $this->service->updateAssignment($assignment, $request->validated());
        return successResponse('Affectation mise à jour', new MailAssignmentResource($updatedAssignment));
    }

    /**
     * Supprimer une affectation
     * @authenticated
     * @urlParam mail MailItem required The mail item instance.
     * @urlParam assignment MailAssignment required The mail assignment instance.
     * @response 204 { "success": true, "message": "Affectation supprimée" }
     */
    public function destroy(MailItem $mail, MailAssignment $assignment)
    {
        $this->service->deleteAssignment($assignment);
        return successResponse('Affectation supprimée', [], 204);
    }   
}
