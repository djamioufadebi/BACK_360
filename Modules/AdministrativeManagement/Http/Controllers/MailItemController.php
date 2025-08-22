<?php

namespace Modules\AdministrativeManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\AdministrativeManagement\Entities\MailItem;
use Modules\AdministrativeManagement\Services\MailService;
use Modules\AdministrativeManagement\Transformers\MailItem\MailResource;
use Modules\AdministrativeManagement\Http\Requests\MailItem\StoreMailItemRequest;
use Modules\AdministrativeManagement\Http\Requests\MailItem\UpdateMailItemRequest;

class MailItemController extends Controller
{
    public function __construct(protected MailService $service) {}

    /**
     * @group Administration - Courriels
     * @subgroup Gestion des courriels
     * Liste des courriels
     * @authenticated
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
        $mails = $this->service->getAllMails($request);
        return successResponse('Liste des courriels', $mails);
    }

    /**
     * @group Administration - Courriels
     * @subgroup Gestion des courriels
     * Créer un nouveau courriel
     * @authenticated
     * @bodyParam subject string required Titre du courriel. Exemple: Nouveau courriel
     * @bodyParam reference_code string nullable Code de référence. Exemple: REF-2025-001
     * @bodyParam mail_type string required Type de courriel. Valeurs possibles: internal, external. Exemple: internal
     * @bodyParam priority string required Priorité du courriel. Valeurs possibles: low, medium, high. Exemple: high
     * @bodyParam confidentiality string required Confidentialité. Valeurs possibles: public, confidential. Exemple: confidential
     * @bodyParam sender_id integer required ID de l'expéditeur (Contact). Exemple: 1
     * @bodyParam recipient_id integer required ID du destinataire (Contact). Exemple: 2
     * @bodyParam date_sent date nullable Date d'envoi. Exemple: 2025-08-22
     * @bodyParam date_received date nullable Date de réception. Exemple: 2025-08-22
     * @bodyParam content string required Contenu du courriel. Exemple: Contenu du message
     * @bodyParam attachments file nullable Pièces jointes (PDF, DOC, DOCX, JPG, JPEG, PNG, max 10MB). Exemple: file1.pdf
     * @bodyParam assigned_to integer nullable ID de l'utilisateur assigné. Exemple: 1
     * @bodyParam status string nullable Statut de l'affectation. Valeurs possibles: pending, in_progress, completed. Exemple: pending
     * @bodyParam deadline date nullable Date limite d'affectation. Exemple: 2025-08-30
     * @response 201 { "success": true, "message": "Courriel créé avec succès", "data": { "uuid": "550e8400-e29b-41d4-a716-446655440000", "subject": "Nouveau courriel", "sender": {...}, "recipient": {...}, "attachments": [...], "assignments": [...], "historyLogs": [...] } }
     * @response 422 { "success": false, "error": true, "message": "Erreur de validation", "errorsList": {...} }
     */
    public function store(StoreMailItemRequest $request)
    {
        $mail = $this->service->createMail($request->validated());
        return successResponse('Courriel créé avec succès', new MailResource($mail));
    }

    /**
     * @group Administration - Courriels
     * @subgroup Gestion des courriels
     * Mettre à jour un courriel
     * @authenticated
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam subject string nullable Titre du courriel. Exemple: Nouveau courriel
     * @bodyParam reference_code string nullable Code de référence. Exemple: REF-2025-001
     * @bodyParam mail_type string nullable Type de courriel. Valeurs possibles: internal, external. Exemple: internal
     * @bodyParam priority string nullable Priorité du courriel. Valeurs possibles: low, medium, high. Exemple: high
     * @bodyParam confidentiality string nullable Confidentialité. Valeurs possibles: public, confidential. Exemple: confidential
     * @bodyParam sender_id integer nullable ID de l'expéditeur (Contact). Exemple: 1
     * @bodyParam recipient_id integer nullable ID du destinataire (Contact). Exemple: 2
     * @bodyParam date_sent date nullable Date d'envoi. Exemple: 2025-08-22
     * @bodyParam date_received date nullable Date de réception. Exemple: 2025-08-22
     * @bodyParam content string nullable Contenu du courriel. Exemple: Contenu du message
     * @bodyParam attachments file nullable Pièces jointes (PDF, DOC, DOCX, JPG, JPEG, PNG, max 10MB). Exemple: file1.pdf
     * @bodyParam assigned_to integer nullable ID de l'utilisateur assigné. Exemple: 1
     * @bodyParam status string nullable Statut de l'affectation. Valeurs possibles: pending, in_progress, completed. Exemple: pending
     * @bodyParam deadline date nullable Date limite d'affectation. Exemple: 2025-08-30
     * @response 200 { "success": true, "message": "Courriel mis à jour avec succès", "data": {...} }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function update(MailItem $mail, UpdateMailItemRequest $request)
    {
        $mail = $this->service->updateMail($mail, $request->validated());
        return successResponse('Courriel mis à jour avec succès', new MailResource($mail));
    }


    /**
     * @group Administration - Courriels
     * @subgroup Gestion des courriels
     * Supprimer un courriel
     * @authenticated
     * @urlParam uuid string required L'UUID du courriel. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @response 204 { "success": true, "message": "Courriel supprimé avec succès" }
     * @response 404 { "success": false, "message": "Courriel non trouvé." }
     */
    public function destroy(MailItem $mail)
    {
        $this->service->deleteMail($mail);
        return successResponse('Message supprimé');
    }
}
