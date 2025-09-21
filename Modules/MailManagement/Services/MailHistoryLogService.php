<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Entities\MailHistoryLog;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\MailHistoryLogRepository;

class MailHistoryLogService 
{
    public function __construct(protected MailHistoryLogRepository $history_log_repository) {}

    public function getAllMailLogs(Request $request, MailItem $mailItem)
    {
        return $this->history_log_repository->all($request, $mailItem);
    }

    public function createMailLog(array $data, MailItem $mailItem): MailHistoryLog
    {
        return $this->history_log_repository->create($data, $mailItem);
    }

    public function updateMailLog(MailHistoryLog $historyLog, MailItem $mailItem, array $data): MailHistoryLog
    {
        return $this->history_log_repository->update($mailItem, $historyLog, $data);
    }

    public function deleteMailLog(MailHistoryLog $historyLog, MailItem $mailItem): bool
    {
        return $this->history_log_repository->delete($mailItem, $historyLog);
    }

    public function getAllMailHistoryLogs(Request $request)
    {
        return $this->history_log_repository->getAll($request);
    }

    public function getByMailItemId(int $mailItemId): AnonymousResourceCollection
    {
        return $this->history_log_repository->getByMailId($mailItemId);
    }

     /**
     * NOUVELLE MÉTHODE GÉNÉRIQUE
     * Enregistre une action dans l'historique du courrier.
     * @param MailItem $mail Le courrier concerné.
     * @param string $action Le type d'action (depuis MailActionType Enum).
     * @param array $details Un tableau de détails contextuels.
     * @param string|null $remarks Un commentaire décrivant l'action.
     * @return MailHistoryLog
     */
    public function logAction(MailItem $mail, string $action, array $details = [], ?string $remarks = null): MailHistoryLog
    {
        $logData = [
            'action' => $action,
            'details' => $details,
            'remarks' => $remarks,
        ];
        return $this->createMailLog($logData, $mail);
    }

    /**
     * Enregistrer une action après une affectation
     */
    public function logAssignmentAction(MailItem $mail, MailAssignment $assignment, string $action, array $details = [])
    {
        $logData = [
            'action' => $action,
            'details' => $details,
            'remarks' => $details['remarks'] ?? 'Action automatique après affectation',
        ];
        return $this->createMailLog($logData, $mail);
    }
}