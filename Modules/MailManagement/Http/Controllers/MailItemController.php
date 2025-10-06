<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\MailManagement\Entities\MailItem;
use Symfony\Component\HttpFoundation\Response;
use Modules\MailManagement\Services\MailItemService;
use Modules\MailManagement\Http\Requests\CloseMailRequest;
use Modules\MailManagement\Http\Requests\ReturnMailRequest;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Modules\MailManagement\Transformers\MailItem\MailListResource;
use Modules\MailManagement\Http\Requests\MailItem\StoreMailRequest;
use Modules\MailManagement\Http\Requests\MailItem\UpdateMailRequest;
use Modules\MailManagement\Repositories\Eloquent\MailItemRepository;

/**
 * @group Administrative Management - Mail Items
 * @subgroup Mail Management
 * Gestion des courriels
 */
class MailItemController extends Controller
{

    public function __construct(protected MailItemService $mail_service, protected MailItemRepository $mailItemRepository) {}

    /**
     * @urlParam page integer nullable Page actuelle. Exemple: 1
     * @urlParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @urlParam search string nullable Recherche. Exemple: courriel
     * @urlParam sort string nullable Tri. Exemple: subject
     * @urlParam order string nullable Ordre. Valeurs possibles: asc, desc. Exemple: asc
     * @response 200 { "success": true, "message": "Liste des courriels", "data": {...} }
     * @response 404 { "success": false, "message": "Aucun courriel trouvé." }
     */
    public function index(Request $request)
    {
        $mails = $this->mail_service->getAllMails($request);
        $mails->loadMissing('document', 'attachments', 'sender', 'recipient');
        return successResponse('Liste des courriels', MailListResource::collection($mails));
    }

    /**
     * @authenticated
     * Créer un nouveau courriel
     * @bodyParam subject string required Titre du courriel. Exemple: Nouveau courriel
     * @bodyParam reference_code string nullable Code de référence. Exemple: REF-2025-001
     * @bodyParam mail_type string required Type de courriel. Valeurs possibles: outgoing, incoming. Exemple: outgoing
     * @bodyParam priority string required Priorité du courriel. Valeurs possibles: low, medium, high. Exemple: high
     * @bodyParam confidentiality string required Confidentialité. Valeurs possibles: official, confidential. Exemple: confidential
     * @bodyParam assigne_to_uuid string nullable UUID de l'employé assigné, requis si le courrier est confidantiel. Exemple: "550e8400-e29b-41d4-a716-446655440002"
     * @bodyParam sender_uuid string nullable UUID du contact expéditeur. Exemple: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam recipient_uuid string nullable UUID du contact destinataire. Exemple: "550e8400-e29b-41d4-a716-446655440001"
     * @bodyParam mail_date date nullable Date du courriel. Exemple: 2025-08-22
     * @bodyParam date_sent date nullable Date d'envoi. Exemple: 2025-08-22
     * @bodyParam date_received date nullable Date de réception. Exemple: 2025-08-22
     * @bodyParam content string required Contenu du courriel. Exemple: Contenu du message
     * @bodyParam attachments file nullable Pièces jointes (PDF, DOC, DOCX, JPG, JPEG, PNG, max 10MB). Exemple: file1.pdf
     * @response 201 { "success": true, "message": "Courriel créé avec succès", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "subject": "Nouveau courriel", "sender": {...}, "recipient": {...}, "attachments": [...], "assignments": [...], "historyLogs": [...] } }
     * @response 422 { "success": false, "error": true, "message": "Erreur de validation", "errorsList": {...} }
     */
    public function store(StoreMailRequest $request)
    {
        $mail = $this->mail_service->createMail($request->validated());
        return successResponse('Courriel créé avec succès', new MailItemResource($mail));
    }

    /**
     * Mettre à jour un courriel
     * @authenticated
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam subject string nullable Titre du courriel. Exemple: Nouveau courriel
     * @bodyParam reference_code string nullable Code de référence. Exemple: REF-2025-001
     * @bodyParam mail_type string nullable Type de courriel. Valeurs possibles: internal, external. Exemple: internal
     * @bodyParam priority string nullable Priorité du courriel. Valeurs possibles: low, medium, high. Exemple: high
     * @bodyParam confidentiality string nullable Confidentialité. Valeurs possibles: official, confidential. Exemple: confidential
     * @bodyParam assigne_to_uuid string nullable UUID de l'employé assigné, requis si le courrier est confidantiel. Exemple: "550e8400-e29b-41d4-a716-446655440002"
     * @bodyParam sender_uuid string nullable UUID du contact expéditeur. Exemple: "550e8400-e29b-41d4-a716-446655440000"
     * @bodyParam recipient_uuid string nullable UUID du contact destinataire. Exemple: "550e8400-e29b-41d4-a716-446655440001"
     * @bodyParam mail_date date nullable Date du courriel. Exemple: 2025-08-22
     * @bodyParam date_sent date nullable Date d'envoi. Exemple: 2025-08-22
     * @bodyParam date_received date nullable Date de réception. Exemple: 2025-08-22
     * @bodyParam content string nullable Contenu du courriel. Exemple: Contenu du message
     * @bodyParam attachments file nullable Pièces jointes (PDF, DOC, DOCX, JPG, JPEG, PNG, max 10MB). Exemple: file1.pdf
     * @response 200 { "success": true, "message": "Courriel mis à jour avec succès", "data": {"uuid": "550e8400-e29b-41d4-a716-446655440000", "subject": "Nouveau courriel", "sender": {...}, "recipient": {...}, "attachments": [...], "assignments": [...], "historyLogs": [...] } }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function update(MailItem $mail_item, UpdateMailRequest $request)
    {
        $mail = $this->mail_service->updateMail($mail_item, $request->validated());
        return successResponse('Courriel mis à jour avec succès', new MailItemResource($mail));
    }


    /**
     * Obtenir un courriel
     * @authenticated
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Courriel récupéré avec succès", "data": {"uuid": "550e8400-e29b-41d4-a716-446655440000", "subject": "Nouveau courriel", "sender": {...}, "recipient": {...}, "attachments": [...], "assignments": [...], "historyLogs": [...] } }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function show(MailItem $mail_item)
    {
        $mail_item = $this->mail_service->getById($mail_item->id);
        return successResponse('Courriel récupéré avec succès', new MailItemResource($mail_item));
    }


    /**
     * Supprimer un courriel
     * @authenticated
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 204 { "success": true, "message": "Courriel supprimé avec succès" }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function destroy(MailItem $mail_item)
    {
        $this->mail_service->deleteMail($mail_item);
        return successResponse('Courriel supprimé avec succès');
    }

    /**
     * Soumettre un courriel
     * @authenticated
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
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
     * Désactiver un courriel
     * @authenticated
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Courriel désactivé avec succès" }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function disable(MailItem $mail_item)
    {
        $this->mail_service->disableMail($mail_item);
        $customMessage = $mail_item->is_active ? 'Courriel activé avec succès' : 'Courriel désactivé avec succès';
        return successResponse($customMessage);
    }

    /**
     * Marquer un courriel comme lu
     * @authenticated
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 200 { "success": true, "message": "Courriel marqué comme lu" }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function markAsRead(MailItem $mail_item)
    {
        $this->mail_service->markAsRead($mail_item);
        $customMessage = $mail_item->is_read ? 'Courriel marqué comme lu' : 'Courriel marqué comme non lu';
        return successResponse($customMessage);
    }

    /**
     * Obtenir les courriels affectés à un utilisateur
     * @authenticated
     * @response 200 { "success": true, "message": "Liste des courriels affectés", "data": {...} }
     * @response 404 { "success": false, "message": "Aucun courriel trouvé." }
     */
    public function getAssignedMailItems(Request $request)
    {
        $mails = $this->mail_service->getAssignedMails($request);
        return successResponse('Liste des courriels affectés', MailItemResource::collection($mails));
    }

    /**
     * Clôturer définitivement le traitement d'un courrier.
     * @authenticated
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam decision string nullable Décision sur le courriel. 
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
     * @group Administrative Management - Traitement des Courriers
     * @subgroup Mail Management
     * Retourner un courriel pour correction
     *
     * Retourne un courriel pour correction.
     *
     * @authenticated
     * @urlParam uuid string required L'UUID du courriel. Example: "96b5b5b0-5b5b-4b5b-8b5b-5b5b5b5b5b5b"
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
     * "message": "Courriel non trouvé."
     * }
     */
    public function return(ReturnMailRequest $request, MailItem $mail_item)
    {
        $validatedData = $request->validated();
        $mail_item = $this->mail_service->returnMailForCorrection($mail_item, $validatedData);
        return successResponse('Le courrier a été retourné pour correction.', new MailItemResource($mail_item));
    }

    /**
     * @authenticated
     * @response 200 { "success": true, "message": "Liste des courriels affectés", "data": {...} }
     * @response 404 { "success": false, "message": "Aucun courriel trouvé." }
     */
    public function stats()
    {
        $stats = $this->mailItemRepository->getUserMailStats();

        return successResponse('Statistiques des courriels', $stats);
    }
}
