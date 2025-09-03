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

    public function getAll(Request $request, MailItem $mailItem)
    {
        return $this->history_log_repository->all($request, $mailItem);
    }

    public function create(array $data, MailItem $mailItem): MailHistoryLog
    {
        return $this->history_log_repository->create($data, $mailItem);
    }

    public function update(MailHistoryLog $historyLog, MailItem $mailItem, array $data): MailHistoryLog
    {
        return $this->history_log_repository->update($mailItem, $historyLog, $data);
    }

    public function delete(MailHistoryLog $historyLog, MailItem $mailItem): bool
    {
        return $this->history_log_repository->delete($mailItem, $historyLog);
    }

    public function getAllMailHistoryLogs(Request $request)
    {
        return $this->history_log_repository->getAll($request);
    }

    public function getByMailId(int $mailId): AnonymousResourceCollection
    {
        return $this->history_log_repository->getByMailId($mailId);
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
        return $this->create($logData, $mail);
    }
}