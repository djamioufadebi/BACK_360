<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Log;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Entities\MailAttachment;
use Modules\MailManagement\Entities\MailHistoryLog;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Modules\MailManagement\Repositories\Contracts\MailItemInterface;

class MailItemRepository implements MailItemInterface
{
    use DynamicQueryTrait;

    public function getAllMails(Request $request): AnonymousResourceCollection
    {
        $query = MailItem::with(['sender', 'recipient', 'attachments', 'assignments', 'historyLogs']);

        // Définir les colonnes recherchables
        $searchableColumns = [
            'subject',
            'reference_code',
            'mail_type',
            'priority',
            'confidentiality',
            'sender_id',
            'recipient_id',
            'date_sent',
            'date_received',
            'content',
            'created_by',
            'updated_by',
            'status',
            'is_started',
            'is_published',
            'is_active',
            'is_archived',
            'archived_by',
            'archived_at'
        ];

        // Appliquer la recherche dynamique
        $query = $this->applyDynamicSearch($query, $request, $searchableColumns);

        // Appliquer la pagination et le tri
        $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        if ($mails->isEmpty()) {
            Log::warning('Aucune donnée de courriel trouvée avec les filtres appliqués.');
        }

        return MailItemResource::collection($mails);
    }

    public function createMail(array $data): MailItem
    {
        $mail = MailItem::create($data);
        return $mail->load(['attachments', 'assignments', 'historyLogs', 'sender', 'recipient']);
    }

    public function updateMail(MailItem $mail, array $data): MailItem
    {
        $mail->update($data);
        return $mail->load(['attachments', 'assignments', 'historyLogs', 'sender', 'recipient']);
    }

    public function deleteMail(MailItem $mail): bool
    {
        return $mail->delete();
    }

    public function deleteAssignment(MailAssignment $assignment): bool
    {
        return $assignment->delete();
    }

    public function deleteHistoryLog(MailHistoryLog $historyLog): bool
    {
        return $historyLog->delete();
    }

    public function deleteAttachment(MailAttachment $attachment): bool
    {
        return $attachment->delete();
    }

    public function findMailByUuid( $uuid): MailItem
    {
        try {
            return MailItem::with(['attachments', 'assignments', 'historyLogs', 'sender', 'recipient'])
                ->where('uuid', $uuid)->first();
        } catch (ModelNotFoundException $e) {
            throw new ModelNotFoundException("Courriel non trouvé.");
        }
    }

    public function createAssignment($mailId, $assignedTo, $status, $deadline): MailAssignment
    {
        return MailAssignment::create([
            'mail_id' => $mailId,
            'assigned_to' => $assignedTo,
            'status' => $status,
            'deadline' => $deadline,
        ]);
    }

    public function createHistoryLog($mailId, $action, $doneBy, $doneAt, $remarks): MailHistoryLog
    {
        return MailHistoryLog::create([
            'mail_id' => $mailId,
            'action' => $action,
            'done_by' => $doneBy,
            'done_at' => $doneAt,
            'remarks' => $remarks,
        ]);
    }

    public function attachFile($mailId, $filePath, $fileName): MailAttachment
    {
        return MailAttachment::create([
            'mail_id' => $mailId,
            'file_path' => $filePath,
            'file_name' => $fileName,
        ]);
    }
}
