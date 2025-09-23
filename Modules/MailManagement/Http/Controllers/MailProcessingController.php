<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\MailManagement\Entities\MailTreatment;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Services\MailProcessingService;
use Modules\MailManagement\Http\Requests\StoreTreatmentRequest;
use Modules\MailManagement\Http\Requests\MailProcessing\StoreCommentRequest;

/**
 * @group Administrative Management - Traitement des Courriers
 * @subgroup Mail Management
 *
 * Endpoints pour gérer les actions de traitement sur un courrier affecté.
 * Ces actions sont typiquement effectuées par l'utilisateur à qui le courrier a été assigné.
 */
class MailProcessingController extends Controller
{

    public function __construct(protected MailProcessingService $processing_service) {}

    /**
     * @authenticated
     * @urlParam assignment string required L'UUID de l'affectation. Exemple: "550e8400-e29b-41d4-a716-446655440000"
     */
    public function index(MailAssignment $assignment)
    {
        $this->processing_service->getAllMailAssignments($assignment);
        return successResponse('Liste des affectations', $assignment);
    }

    /**
     * @group Administrative Management - Traitement des Courriers
     * @subgroup Mail Management
     * Commencer le traitement
     *
     * Marque une affectation avec le statut "en cours".
     * Ceci signifie que le traitement du courrier a commencé.
     *
     * @authenticated
     * @urlParam assignment string required L'UUID de l'affectation. Example: "96b5b5b0-5b5b-4b5b-8b5b-5b5b5b5b5b5b"
     * @response 200 {
     * "success": true,
     * "message": "Le traitement du courrier a commencé."
     * }
     * @response 404 {
     * "message": "Affectation non trouvée."
     * }
     */
    public function startProcessing(MailAssignment $assignment)
    {
        $this->processing_service->startProcessing($assignment);
        return successResponse('Le traitement du courrier a commencé.');
    }

    /**
     * @group Administrative Management - Traitement des Courriers
     * @subgroup Mail Management
     * Compléter le traitement
     *
     * Marque une affectation avec le statut "complété".
     * Ceci signifie que le travail requis sur le courrier est terminé.
     *
     * @authenticated
     * @urlParam assignment string required L'UUID de l'affectation. Example: "96b5b5b0-5b5b-4b5b-8b5b-5b5b5b5b5b5b"
     * @response 200 {
     * "success": true,
     * "message": "Le courrier a été marqué comme traité."
     * }
     * @response 404 {
     * "message": "Affectation non trouvée."
     * }
     */
    public function completeProcessing(MailAssignment $assignment)
    {
        $this->processing_service->completeProcessing($assignment);
        return successResponse('Le courrier a été marqué comme traité.');
    }

    /**
     * @group Administrative Management - Traitement des Courriers
     * @subgroup Mail Management
     * Ajouter un commentaire
     *
     * Ajoute un commentaire à une affectation.
     *
     * @authenticated
     * @urlParam assignment string required L'UUID de l'affectation. Example: "96b5b5b0-5b5b-4b5b-8b5b-5b5b5b5b5b5b"
     * @bodyParam comment string required Le commentaire à ajouter. Example: "Commentaire de test"
     * @bodyParam attachments array required Les pièces jointes à ajouter. Example: ["file1.pdf", "file2.pdf"]
     * @response 200 {
     * "success": true,
     * "message": "Commentaire ajouté avec succès."
     * }
     * @response 404 {
     * "message": "Affectation non trouvée."
     * }
     */
    public function addComment(StoreCommentRequest $request, MailAssignment $assignment)
    {
        $this->processing_service->addComment($assignment, $request->validated()['comment']);
        return successResponse('Commentaire ajouté avec succès.');
    }

    /**
     * @group Administrative Management - Traitement des Courriers
     * @subgroup Mail Management
     * Ajouter un traitement (compte-rendu et fichiers)
     *
     * C'est l'endpoint principal pour documenter une action de traitement. Il permet d'enregistrer
     * un compte-rendu détaillé (commentaire) et d'y joindre des fichiers justificatifs (scans, réponses, etc.).
     * Chaque appel à cet endpoint crée une nouvelle entrée dans le dossier de traitement du courrier.
     *
     * @authenticated
     * @urlParam assignment string required L'UUID de l'affectation. Example: "96b5b5b0-5b5b-4b5b-8b5b-5b5b5b5b5b5b"
     * @bodyParam comment string required Le compte-rendu de l'action de traitement. Example: "Le document a été validé et envoyé au service comptabilité pour archivage."
     * @bodyParam attachments file[] nullable Un tableau de fichiers à joindre. Formats autorisés : PDF, DOC, DOCX, JPG, PNG. Taille max : 10MB par fichier.
     *
     * @response 200 {
     * "success": true,
     * "message": "Traitement ajouté avec succès au dossier du courrier."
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
    public function storeTreatment(MailAssignment $assignment, StoreTreatmentRequest $request)
    {
        $this->processing_service->storeTreatment($assignment, $request->validated());
        return successResponse('Traitement ajouté avec succès.');
    }


    /**
     * @group Administrative Management - Traitement des Courriers
     * @subgroup Mail Management
     * Valider un traitement
     *
     * C'est l'endpoint pour valider un traitement. Il permet de marquer un traitement comme validé.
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
    public function validateTreatment(MailTreatment $treatment, StoreTreatmentRequest $request)
    {
        $this->processing_service->validateTreatment($treatment, $request->validated());
        return successResponse('Traitement validé avec succès.');
    }
    
    
}
