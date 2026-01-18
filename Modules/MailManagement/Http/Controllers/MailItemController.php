<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Http\Requests\AddAttachmentsRequest;
use Modules\MailManagement\Http\Requests\CloseMailRequest;
use Modules\MailManagement\Http\Requests\FinaliseMailRequest;
use Modules\MailManagement\Http\Requests\MailItem\StoreMailRequest;
use Modules\MailManagement\Http\Requests\MailItem\UpdateMailRequest;
use Modules\MailManagement\Http\Requests\ReturnMailForCorrectionRequest;
use Modules\MailManagement\Http\Requests\ReturnMailRequest;
use Modules\MailManagement\Http\Requests\SendMailRequest;
use Modules\MailManagement\Repositories\Eloquent\MailItemRepository;
use Modules\MailManagement\Services\MailItemService;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Modules\MailManagement\Transformers\MailItem\MailListResource;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group Administrative Management - Mail Items
 *
 * @subgroup Mail Management
 * Gestion des courriers
 */
class MailItemController extends Controller
{
    public function __construct(protected MailItemService $mail_service, protected MailItemRepository $mailItemRepository) {}

    /**
     * @urlParam page integer nullable Page actuelle. Exemple: 1
     * @urlParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @urlParam search string nullable Recherche. Exemple: courrier
     * @urlParam sort string nullable Tri. Exemple: subject
     * @urlParam order string nullable Ordre. Valeurs possibles: asc, desc. Exemple: asc
     *
     * @response 200 { "success": true, "message": "Liste des courriers", "data": {...} }
     * @response 404 { "success": false, "message": "Aucun courrier trouvé." }
     */
    public function index(Request $request)
    {
        $mails = $this->mail_service->getAllMails($request);

        return successResponse('Liste des courriers', MailListResource::collection($mails));
    }

    /**
     * @authenticated
     * Créer un nouveau courrier
     *
     * @bodyParam subject string required Titre du courrier. Exemple: Nouveau courrier
     * @bodyParam reference_code string nullable Code de référence. Exemple: REF-2025-001
     * @bodyParam mail_type string required Type de courrier. Valeurs possibles: outgoing, incoming. Exemple: outgoing
     * @bodyParam priority string required Priorité du courrier. Valeurs possibles: low, medium, high. Exemple: high
     * @bodyParam confidentiality string required Confidentialité. Valeurs possibles: official, confidential. Exemple: confidential
     * @bodyParam assigne_to_uuid string nullable UUID de l'employé assigné, requis si le courrier est confidantiel. Exemple: "550e8400-e29b-41d4-a716-446655440002"
     * @bodyParam sender_uuid string nullable UUID du contact expéditeur. Exemple: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam in_response_to_uuid string nullable UUID du courrier auquel on répond (si le courrier est une réponse). Exemple: "550e8400-e29b-41d4-a716-446655440001"
     * @bodyParam recipient_uuid string nullable UUID du contact destinataire. Exemple: "550e8400-e29b-41d4-a716-446655440001"
     * @bodyParam mail_date date nullable Date du courrier. Exemple: 2025-08-22
     * @bodyParam date_sent date nullable Date d'envoi. Exemple: 2025-08-22
     * @bodyParam date_received date nullable Date de réception. Exemple: 2025-08-22
     * @bodyParam content string required Contenu du courrier. Exemple: Contenu du message
     * @bodyParam attachments file nullable Pièces jointes (PDF, DOC, DOCX, JPG, JPEG, PNG, max 10MB). Exemple: file1.pdf
     *
     * @response 201 { "success": true, "message": "Courrier créé avec succès", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "subject": "Nouveau courriel", "sender": {...}, "recipient": {...}, "attachments": [...], "assignments": [...], "historyLogs": [...] } }
     * @response 422 { "success": false, "error": true, "message": "Erreur de validation", "errorsList": {...} }
     */
    public function store(StoreMailRequest $request)
    {
        $mail = $this->mail_service->createMail($request->validated());

        return successResponse('Courriel créé avec succès', new MailItemResource($mail));
    }

    /**
     * Mettre à jour un courrier
     *
     * @authenticated
     *
     * @urlParam uuid string required L'UUID du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @bodyParam subject string nullable Titre du courrier. Exemple: Nouveau courrier
     * @bodyParam reference_code string nullable Code de référence. Exemple: REF-2025-001
     * @bodyParam mail_type string nullable Type de courrier. Valeurs possibles: internal, external. Exemple: internal
     * @bodyParam priority string nullable Priorité du courrier. Valeurs possibles: low, medium, high. Exemple: high
     * @bodyParam confidentiality string nullable Confidentialité. Valeurs possibles: official, confidential. Exemple: confidential
     * @bodyParam assigne_to_uuid string nullable UUID de l'employé assigné, requis si le courrier est confidantiel. Exemple: "550e8400-e29b-41d4-a716-446655440002"
     * @bodyParam sender_uuid string nullable UUID du contact expéditeur. Exemple: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam in_response_to_uuid string nullable UUID du courrier auquel on répond (si le courrier est une réponse). Exemple: "550e8400-e29b-41d4-a716-446655440001"
     * @bodyParam recipient_uuid string nullable UUID du contact destinataire. Exemple: "550e8400-e29b-41d4-a716-446655440001"
     * @bodyParam mail_date date nullable Date du courrier. Exemple: 2025-08-22
     * @bodyParam date_sent date nullable Date d'envoi. Exemple: 2025-08-22
     * @bodyParam date_received date nullable Date de réception. Exemple: 2025-08-22
     * @bodyParam content string nullable Contenu du courrier. Exemple: Contenu du message
     * @bodyParam attachments file nullable Pièces jointes (PDF, DOC, DOCX, JPG, JPEG, PNG, max 10MB). Exemple: file1.pdf
     *
     * @response 200 { "success": true, "message": "Courrier mis à jour avec succès", "data": {"uuid": "550e8400-e29b-41d4-a716-446655440000", "subject": "Nouveau courriel", "sender": {...}, "recipient": {...}, "attachments": [...], "assignments": [...], "historyLogs": [...] } }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function update(MailItem $mail_item, UpdateMailRequest $request)
    {
        $mail = $this->mail_service->updateMail($mail_item, $request->validated());

        return successResponse('Courriel mis à jour avec succès', new MailItemResource($mail));
    }

    /**
     * Obtenir un courrier
     *
     * @authenticated
     *
     * @urlParam uuid string required L'UUID du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 { "success": true, "message": "Courrier récupéré avec succès", "data": {"uuid": "550e8400-e29b-41d4-a716-446655440000", "subject": "Nouveau courriel", "sender": {...}, "recipient": {...}, "attachments": [...], "assignments": [...], "historyLogs": [...] } }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function show(MailItem $mail_item)
    {
        Log::info($mail_item);
        $mail_item = $this->mail_service->getById($mail_item->id);
        $mail_item->loadMissing(
            'document',
            'attachments',
            'sender',
            'recipient',
            'historyLogs',
            'submittedBy',
            'assignments',
            'assignments.creator',
            'assignments.editor',
            'treatments.creator',
            'treatments.editor',
            'assignments.employees',
            'assignments.departments',
            'assignments.groups',
            'mailNature',
            'creator',
            'editor',
            'inResponseTo',
            'inResponseTo.sender',
            'inResponseTo.recipient',
            'deliveryDocumentAttachment'
        );

        return successResponse('Courriel récupéré avec succès', new MailItemResource($mail_item));
    }

    /**
     * Supprimer un courrier
     *
     * @authenticated
     *
     * @urlParam uuid string required L'UUID du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 204 { "success": true, "message": "Courriel supprimé avec succès" }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function destroy(MailItem $mail_item)
    {
        $this->mail_service->deleteMail($mail_item);

        return successResponse('Courriel supprimé avec succès');
    }

    /**
     * Soumettre un courrier
     *
     * @authenticated
     *
     * @urlParam uuid string required L'UUID du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 { "success": true, "message": "Courriel soumis avec succès" }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function submit(MailItem $mail_item)
    {
        $mail_item = $this->mail_service->submitMail($mail_item);
        $mail_item->loadMissing('document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy');
        $customMessage = $mail_item->is_submitted ? 'Soumission du courriel avec succès' : 'Annulation de la soumission du courriel avec succès';

        return successResponse($customMessage, new MailItemResource($mail_item));
    }

    /**
     * Obtenir les courriers affectés à un utilisateur
     *
     * @authenticated
     *
     * @response 200 { "success": true, "message": "Liste des courriers affectés", "data": {...} }
     * @response 404 { "success": false, "message": "Aucun courrier trouvé." }
     */
    public function getAssignedToMeMailItems(Request $request)
    {
        $mails = $this->mail_service->getAssignedToMeMails($request);

        return successResponse('Liste des courriers affectés', MailItemResource::collection($mails));
    }

    /**
     * Clôturer définitivement le traitement d'un courrier.
     *
     * @authenticated
     *
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @bodyParam decision string nullable Décision sur le courriel.
     *
     * @response 200 { "success": true, "message": "Courriel clôturé avec succès" }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function close(CloseMailRequest $request, MailItem $mail_item)
    {
        $validatedData = $request->validated();
        $closedMail = $this->mail_service->closeMail($mail_item, $validatedData);

        return successResponse('Le courriel a été clôturé avec succès.', new MailItemResource($closedMail));
    }

    /**
     * Marquer un courrier comme envoyé.
     *
     * @authenticated
     *
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 { "success": true, "message": "Courriel marqué comme envoyé avec succès" }
     *
     * @bodyParam reference_code string nullable Code de référence du courriel sortant avant l'envoi. Exemple: "REF-2025-0001"
     *
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function send(SendMailRequest $request, MailItem $mail_item)
    {
        $validatedData = $request->validated();
        $mail_item = $this->mail_service->sendMail($mail_item, $validatedData);
        $customMessage = $mail_item->is_sent ? 'Le courriel a été marqué comme envoyé avec succès.' : 'Le courriel a été marqué comme non envoyé avec succès.';

        return successResponse($customMessage, new MailItemResource($mail_item));
    }

    /**
     * @group Administrative Management - Traitement des Courriers
     *
     * @subgroup Mail Management
     * Retourner un courrier pour correction
     *
     * Retourne un courriel pour correction.
     *
     * @authenticated
     *
     * @urlParam uuid string required L'UUID du courriel. Example: "96b5b5b0-5b5b-4b5b-8b5b-5b5b5b5b5b5b"
     *
     * @bodyParam decision string required Le compte-rendu de l'action de traitement. Example: "Le document a été validé et envoyé au service comptabilité pour archivage."
     *
     * @response 200 {
     * "success": true,
     * "message": "Courriel retourné pour correction."
     * }
     * @response 422 {
     * "success": false,
     * "message": "Erreur de validation"
     * }
     * @response 404 {
     * "success": false,
     * "message": "Courrier non trouvé."
     * }
     */
    public function return(ReturnMailRequest $request, MailItem $mail_item)
    {
        $validatedData = $request->validated();
        $mail_item = $this->mail_service->returnMail($mail_item, $validatedData);

        return successResponse('Le courrier a été retourné.', new MailItemResource($mail_item));
    }

    /**
     * @authenticated
     *
     * @response 200 { "success": true, "message": "Liste des courriers affectés", "data": {...} }
     * @response 404 { "success": false, "message": "Aucun courrier trouvé." }
     */
    public function stats()
    {
        $stats = $this->mailItemRepository->getUserMailStats();

        return successResponse('Statistiques des courriels', $stats);
    }

    /**
     * @authenticated
     *
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 { "success": true, "message": "Contexte de réponse récupéré avec succès", "data": {...} }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function replyContext(MailItem $mail_item)
    {
        $mail = $this->mail_service->replyContext($mail_item);

        return successResponse('Contexte de réponse récupéré avec succès', $mail);
    }

    /**
     * Transmettre un courrier sortant à l’assistant(e) de direction
     *
     * Crée automatiquement une affectation adressée à tous les utilisateurs qui
     * possèdent la permission "create_mailitems" (garde 'api'), c’est-à-dire l’assistant(e) de direction.
     * Le courrier doit être de type "outgoing".
     *
     * @authenticated
     *
     * @urlParam mail_item string required UUID du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @bodyParam instructions string nullable Consignes pour l’assistant(e). Exemple: "Soumettre au Président pour signature."
     * @bodyParam priority string nullable Priorité d’affectation. Exemple: "high"
     *
     * @response 200 {"success":true,"message":"Transmis à l’assistant(e) de direction","data":{...}}
     * @response 409 {"success":false,"message":"Le courrier doit être de type 'outgoing' et ne pas être complété."}
     * @response 422 {"success":false,"message":"Aucun utilisateur avec la permission create_mailitems."}
     */
    public function transmitToAssistant(MailItem $mail_item)
    {
        $row = $this->mail_service->transmitToAssistant($mail_item);

        return successResponse('Transmis à l’assistant(e) de direction', new MailItemResource($row));
    }

    /**
     * Finaliser un courrier sortant (ajout de la décharge)
     *
     * @authenticated
     *
     * @urlParam mail_item string required UUID du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @bodyParam delivery_document file required Scan/photo de la décharge (pdf/jpg/jpeg/png, max 10 Mo)
     * @bodyParam delivery_document_ref string nullable Référence de la décharge. Exemple: DCH-2025-0042
     * @bodyParam delivery_document_date date nullable Date de la décharge (défaut: maintenant). Exemple: 2025-11-09
     * @bodyParam delivery_document_note string nullable Commentaire. Exemple: Reçu par Mme X
     * @bodyParam override_existing boolean nullable Remplacer une finalisation existante (défaut: false)
     *
     * @response 200 {"success":true,"message":"Courrier finalisé","data":{...}}
     * @response 409 {"success":false,"message":"Conflit de statut (voir règles)."}
     */
    public function finalise(FinaliseMailRequest $request, MailItem $mail_item)
    {
        $data = $request->validated();

        // S’assure que le fichier est bien présent dans $data
        if ($request->hasFile('delivery_document')) {
            $data['delivery_document'] = $request->file('delivery_document');
        }

        $updated = $this->mail_service->finaliseOutgoing($mail_item, $data);
        $updated->loadMissing(
            'document',
            'attachments',
            'sender',
            'recipient',
            'historyLogs',
            'submittedBy',
            'assignments',
            'assignments.employees',
            'assignments.departments',
            'assignments.treatments',
            'deliveryDocumentAttachment'
        );

        return successResponse('Courrier finalisé avec succès', new MailItemResource($updated));
    }

    /**
     * Ajouter des pièces jointes au courrier comme projet de réponse
     *
     * @authenticated
     *
     * @urlParam mail_item string required UUID du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @bodyParam attachments array required Liste des pièces jointes (fichiers). Exemple: [{"file": "file.pdf"}, {"file": "file2.jpg"}]
     * @bodyParam attachment_type string nullable Type de pièce jointe. Exemple: "project"
     * @bodyParam attachment_type_name string nullable Nom du type de pièce jointe. Exemple: "Projet"
     *
     * @response 200 {"success":true,"message":"Pièces jointes ajoutées avec succès","data":{...}}
     * @response 404 {"success":false,"message":"Courriel non trouvé."}
     */
    // Modules/MailManagement/Http/Controllers/MailItemController.php
    public function addAttachments(AddAttachmentsRequest $request, MailItem $mail_item)
    {
        $validated = $request->validated();

        $validated['attachments'] = $request->file('attachments');

        $updated = $this->mail_service->addAttachments($mail_item, $validated);

        return successResponse(
            'Pièces jointes ajoutées avec succès',
            new MailItemResource($updated)
        );
    }

    /**
     * Retourner un courrier pour correction
     *
     * @authenticated
     *
     * @urlParam mail_item string required UUID du courrier. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @bodyParam decision string required L'information sur les améliorations à apporter. Exemple: "Le document a été validé et envoyé au service comptabilité pour archivage."
     *
     * @response 200 {"success":true,"message":"Courrier retourné pour correction","data":{...}}
     * @response 404 {"success":false,"message":"Courriel non trouvé."}
     */
    public function returnForCorrection(ReturnMailForCorrectionRequest $request, MailItem $mail_item)
    {
        $validated = $request->validated();
        $updated = $this->mail_service->returnForCorrection($mail_item, $validated);
        $updated->loadMissing(
            'document',
            'attachments',
            'sender',
            'recipient',
            'historyLogs',
            'submittedBy',
            'assignments',
            'assignments.employees',
            'assignments.departments',
            'assignments.treatments',
            'deliveryDocumentAttachment',
            'creator',
            'editor'
        );

        return successResponse('Courrier retourné pour correction', new MailItemResource($updated));
    }
}
