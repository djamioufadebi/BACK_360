<?php

namespace Modules\MailManagement\Services;

use Modules\MailManagement\Enums\MailActionType;
use Modules\MailManagement\Entities\MailAssignment;

class MailProcessingService 
{
    public function __construct(protected MailHistoryLogService $history_log_service) {}

    public function startProcessing(MailAssignment $assignment): void
    {
        // 1. Mettre à jour le statut de l'affectation
        $assignment->update(['status' => 'in_progress']);

        // 2. Logger l'action
        $this->history_log_service->logAction(
            $assignment->mailItem,
            MailActionType::PROCESSING_STARTED->value,
            ['assignment_id' => $assignment->id],
            "Le traitement a été démarré par {$assignment->assignedTo->full_name}."
        );
    }

    public function completeProcessing(MailAssignment $assignment): void
    {
        // 1. Mettre à jour le statut de l'affectation
        $assignment->update(['status' => 'completed']);

        // 2. Logger l'action
        $this->history_log_service->logAction(
            $assignment->mailItem,
            MailActionType::PROCESSED->value,
            ['assignment_id' => $assignment->id],
            "Le traitement a été complété par {$assignment->assignedTo->full_name}."
        );
    }

    public function addComment(MailAssignment $assignment, string $comment): void
    {
        // Ici, on ne change pas le statut, on logge juste le commentaire
        $this->history_log_service->logAction(
            $assignment->mailItem,
            MailActionType::COMMENT_ADDED->value,
            [
                'assignment_id' => $assignment->id,
                'comment' => $comment
            ],
            "Nouveau commentaire de {$assignment->assignedTo->full_name}."
        );
    }
}