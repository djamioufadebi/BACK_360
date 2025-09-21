<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailHistoryLog;
use Modules\MailManagement\Services\MailHistoryLogService;
use Modules\MailManagement\Transformers\MailHistoryLog\MailHistoryLogResource;
use Modules\MailManagement\Http\Requests\MailHistoryLog\StoreMailHistoryLogRequest; 
use Modules\MailManagement\Http\Requests\MailHistoryLog\UpdateMailHistoryLogRequest;
use Illuminate\Http\Request;

/**
 * @group Administrative Management - Les historiques des courriels
 * @subgroup Mail Management
 * Gestion des historiques des courriels
 */
class MailHistoryLogController extends Controller
{
    public function __construct(protected MailHistoryLogService $history_log_service) {}

    /**
     * Liste des historiques pour un courriel
     * @authenticated
     * @urlParam mail MailItem required L'instance du mail item.
     * @queryParam page integer nullable Page actuelle. Exemple: 1
     * @queryParam per_page integer nullable Nombre d'éléments par page. Exemple: 10
     * @queryParam search string nullable Recherche par action ou remarques. Exemple: "envoyé"
     * @queryParam sort string nullable Tri. Exemple: done_at
     * @queryParam order string nullable Ordre. Valeurs possibles: asc, desc. Exemple: desc
     * @response 200 {
     *   "success": true,
     *   "message": "Liste des historiques",
     *   "data": [
     *     {
     *       "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *       "action": "created",
     *       "details": {"remarks": "Création initiale"},
     *       "done_at": "2025-09-02 09:00:00",
     *       "done_by": {...},
     *       "mail": {...}
     *     }
     *   ]
     * }
     * @response 404 { "success": false, "message": "Aucun historique trouvé." }
     */
    public function index(Request $request, MailItem $mail_item)
    {
        $history_logs = $this->history_log_service->getAllMailLogs($request, $mail_item);
        return successResponse('Liste des historiques', MailHistoryLogResource::collection($history_logs));
    }


    /**
     * Créer un nouvel historique pour un courriel
     * @authenticated
     * @urlParam mail MailItem required L'instance du mail item.
     * @bodyParam action string required Action effectuée. Exemple: "created"
     * @bodyParam details json nullable Détails de l'action. Exemple: {"status": "pending"}
     * @bodyParam remarks string nullable Remarques supplémentaires. Exemple: "Création manuelle"
     * @response 201 {
     *   "success": true,
     *   "message": "Historique créé avec succès",
     *   "data": {"uuid": "550e8400-e29b-41d4-a716-446655440000", "action": "created", "details": {...}, "done_at": "2025-09-02 09:00:00", ...}
     * }
     * @response 422 { "success": false, "message": "Erreur de validation", "errorsList": {...} }
     */
    public function store(StoreMailHistoryLogRequest $request, MailItem $mail_item)
    {
        $history_log = $this->history_log_service->createMailLog($request->validated(), $mail_item);
        return successResponse('Historique créé avec succès', new MailHistoryLogResource($history_log));
    }

    /**
     * Afficher un historique
     * @authenticated
     * @urlParam mail MailItem required L'instance du mail item.
     * @urlParam history_log MailHistoryLog required L'instance de l'historique.
     */
    public function show(MailHistoryLog $history_log, MailItem $mail_item)
    {
        return successResponse('Détails de l\'historique', new MailHistoryLogResource($history_log));
    }

   /**
     * Mettre à jour un historique
     * @authenticated
     * @urlParam mail MailItem required L'instance du mail item.
     * @urlParam history_log MailHistoryLog required L'instance de l'historique.
     * @bodyParam action string nullable Nouvelle action. Exemple: "updated"
     * @bodyParam details json nullable Nouveaux détails. Exemple: {"status": "completed"}
     * @bodyParam remarks string nullable Nouvelles remarques. Exemple: "Mise à jour manuelle"
     * @response 200 {
     *   "success": true,
     *   "message": "Historique mis à jour",
     *   "data": {"uuid": "550e8400-e29b-41d4-a716-446655440000", "action": "updated", "details": {...}, "done_at": "2025-09-02 09:00:00", ...}
     * }
     * @response 404 { "success": false, "message": "Historique non trouvé." }
     */
    public function update(UpdateMailHistoryLogRequest $request, MailHistoryLog $history_log, MailItem $mail_item)
    {
        $updatedHistoryLog = $this->history_log_service->updateMailLog($history_log, $mail_item, $request->validated());
        return successResponse('Historique mis à jour', new MailHistoryLogResource($updatedHistoryLog));
    }

    /**
     * Supprimer un historique
     * @authenticated
     * @urlParam mail MailItem required L'instance du mail item.
     * @urlParam history_log MailHistoryLog required L'instance de l'historique.
     * @response 204 { "success": true, "message": "Historique supprimé" }
     * @response 404 { "success": false, "message": "Historique non trouvé." }
     */
    public function destroy(MailHistoryLog $history_log, MailItem $mail_item)
    {
        $this->history_log_service->deleteMailLog($history_log, $mail_item);
        return successResponse('Historique supprimé');
    }

    /**
     * Liste de tous les historiques
     * @authenticated
     * @queryParam page integer nullable Numéro de la page. Exemple: 1
     * @queryParam limit integer nullable Nombre d'éléments par page. Exemple: 10
     * @queryParam search string nullable Recherche par action ou remarques. Exemple: "création"
     * @queryParam sort string nullable Champ de tri. Exemple: done_at
     * @queryParam order string nullable Ordre de tri. Valeurs possibles: asc, desc. Exemple: desc
     * @response 200 {
     *   "success": true,
     *   "message": "Liste des historiques",
     *   "data": [{"uuid": "550e8400-e29b-41d4-a716-446655440000", "action": "created", "details": {...}, "done_at": "2025-09-02 09:00:00", ...}]
     * }
     */
    public function getAllMailHistoryLogs(Request $request)
    {
        $history_logs = $this->history_log_service->getAllMailHistoryLogs($request);
        return successResponse('Liste des historiques', MailHistoryLogResource::collection($history_logs));
    }
}
