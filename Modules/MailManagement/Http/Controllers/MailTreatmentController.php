<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\MailManagement\Entities\MailTreatment;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Services\MailTreatmentService;
use Modules\MailManagement\Transformers\MailTreatmentResource;
use Modules\MailManagement\Http\Requests\ValidateTreatmentRequest;
use Modules\MailManagement\Http\Requests\MailComment\StoreMailCommentRequest;
use Modules\MailManagement\Http\Requests\MailTreatment\StoreTreatmentRequest;
use Modules\MailManagement\Http\Requests\MailTreatment\UpdateTreatmentRequest;

/**
 * @group Administrative Management - Traitement des Courriers
 * @subgroup Mail Management
 *
 * Endpoints pour gérer les actions de traitement sur un courrier affecté.
 * Ces actions sont typiquement effectuées par l'utilisateur à qui le courrier a été assigné.
 */
class MailTreatmentController extends Controller
{
    
    public function __construct(protected MailTreatmentService $treatment_service) {}

    /**
     * @authenticated
     * @urlParam assignment string required L'UUID de l'affectation. Exemple: "550e8400-e29b-41d4-a716-446655440000"
     */
    public function index(Request $request, MailAssignment $assignment)
    {
        $treatments = $this->treatment_service->getAllMailTreatment($request, $assignment);
        return successResponse('Liste des traitements', MailTreatmentResource::collection($treatments));
    }

    /**
     * @group Administrative Management - Traitement des Courriers
     * @subgroup Mail Management
     * Enregistrer un traitement
     *
     * Enregistre un traitement pour un courrier affecté.
     *
     * @authenticated
     * @urlParam assignment string required L'UUID de l'affectation. Example: "96b5b5b0-5b5b-4b5b-8b5b-5b5b5b5b5b5b"
     * @bodyParam comment string required Le compte-rendu de l'action de traitement. Example: "Le document a été validé et envoyé au service comptabilité pour archivage."
     * @bodyParam attachments file[] nullable Un tableau de fichiers à joindre. Formats autorisés : PDF, DOC, DOCX, JPG, PNG. Taille max : 10MB par fichier.
     * @response 200 {
     * "success": true,
     * "message": "Le traitement du courrier a été enregistré."
     * }
     * @response 422 {
     * "success": false,
     * "message": "Erreur de validation",
     * "errorsList": {
     * "comment": ["Le champ commentaire est obligatoire."]
     * }
     * }
     * @response 404 {
     * "message": "Affectation non trouvée."
     * }
     */
    public function store(MailAssignment $assignment, StoreTreatmentRequest $request)
    {
        $treatment = $this->treatment_service->storeTreatment($assignment, $request->validated());
        return successResponse('Le traitement du courrier a été enregistré.', new MailTreatmentResource($treatment));
    }

    /**
     * @group Administrative Management - Traitement des Courriers
     * @subgroup Mail Management
     * Afficher un traitement
     *
     * Affiche un traitement spécifique.
     *
     * @authenticated
     * @urlParam treatment string required L'UUID du traitement. Example: "96b5b5b0-5b5b-4b5b-8b5b-5b5b5b5b5b5b"
     * @response 200 {
     * "success": true,
     * "message": "Le traitement a été affiché."
     * }
     * @response 404 {
     * "message": "Traitement non trouvé."
     * }
     */
    public function show(MailTreatment $mail_treatment)
    {
        return successResponse('Le traitement a été affiché.', new MailTreatmentResource($mail_treatment));
    }

    /**
     * @group Administrative Management - Traitement des Courriers
     * @subgroup Mail Management
     * Supprimer un traitement
     *
     * Supprime un traitement spécifique.
     *
     * @authenticated
     * @urlParam treatment string required L'UUID du traitement. Example: "96b5b5b0-5b5b-4b5b-8b5b-5b5b5b5b5b5b"
     * @response 200 {
     * "success": true,
     * "message": "Traitement supprimé avec succès."
     * }
     * @response 404 {
     * "message": "Traitement non trouvé."
     * }
     */
    public function destroy(MailTreatment $mail_treatment)
    {
        $this->treatment_service->destroyTreatment($mail_treatment);
        return successResponse('Traitement supprimé avec succès.');
    }

    /**
     * @group Administrative Management - Traitement des Courriers
     * @subgroup Mail Management
     * Valider un traitement
     *
     * Valide un traitement spécifique.
     *
     * @authenticated
     * @urlParam treatment string required L'UUID du traitement. Example: "96b5b5b0-5b5b-4b5b-8b5b-5b5b5b5b5b5b"
     * @bodyParam comment string required Le compte-rendu de l'action de traitement. Example: "Le document a été validé et envoyé au service comptabilité pour archivage."
     * @bodyParam attachments file[] nullable Un tableau de fichiers à joindre. Formats autorisés : PDF, DOC, DOCX, JPG, PNG. Taille max : 10MB par fichier.
     *
     * @response 200 {
     * "success": true,
     * "message": "Traitement validé avec succès."
     * }
     * @response 422 {
     * "success": false,
     * "message": "Erreur de validation",
     * "errorsList": {
     * "comment": ["Le champ commentaire est obligatoire."]
     * }
     * }
     * @response 404 {
     * "message": "Traitement non trouvé."
     * }
     */
    public function validateTreatment(MailTreatment $mail_treatment, ValidateTreatmentRequest $request)
    {
        $mailtreatmentValidated = $this->treatment_service->validateTreatment($mail_treatment, $request->validated());
        return successResponse('Traitement validé avec succès.', new MailTreatmentResource($mailtreatmentValidated));
    }


}
