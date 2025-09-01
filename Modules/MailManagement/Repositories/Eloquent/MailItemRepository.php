<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Log;
use Modules\MailManagement\Entities\Contact;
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

    public function all(Request $request): AnonymousResourceCollection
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

    public function findById(int $id): ?MailItem
    {
        return MailItem::with(['sender', 'recipient', 'attachments'])->find($id);
    }


    public function create(array $data): MailItem
    {
        return MailItem::create($data);
    }

    public function update(MailItem $mailItem, array $data): MailItem
    {
        $mailItem->update($data);
        return $mailItem;
    }

    public function delete(MailItem $mailItem): bool
    {
        $mailItem->delete();
        return true;
    }

    public function findByReferenceCode(string $referenceCode): ?MailItem
    {
        return MailItem::where('reference_code', $referenceCode)->first();
    }

    public function findByUuid(string $uuid): MailItem
    {

        $mailItem = MailItem::with(['attachments', 'assignments', 'historyLogs', 'sender', 'recipient'])
            ->where('uuid', $uuid)->first();

        if (!$mailItem) {
            throw new ModelNotFoundException("Courriel non trouvé.");
        }

        return $mailItem;
    }

    public function findContactByUuid(string $uuid): Contact
    {
        $contact = Contact::where('uuid', $uuid)->first();
        if (!$contact) {
            throw new ModelNotFoundException("Contact non trouvé.");
        }
        return $contact;
    }

    public function attachFile($mailId, $filePath, $fileName): MailAttachment
    {
        return MailAttachment::create([
            'mail_id' => $mailId,
            'file_path' => $filePath,
            'file_name' => $fileName,
        ]);
    }

    /*public function createAssignment($mailId, $assignedTo, $status, $deadline): MailAssignment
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
    }*/
}
