<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Entities\MailAttachment;
use Modules\MailManagement\Entities\MailHistoryLog;
use Modules\FileManagement\Services\DocumentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Modules\MailManagement\Entities\Assignable;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Modules\MailManagement\Repositories\Contracts\MailItemInterface;

class MailItemRepository implements MailItemInterface
{

    public function __construct(protected DocumentService $document_service) {}
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        //En fonction de l'utilisateur connecté, on récupère les courriers qui lui sont assignés
        $query = MailItem::with(['assignments', 'assignments.employees', 'assignments.departments'])
            ->orderBy('created_at', 'desc');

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

    public function getAssignedMailItems(): AnonymousResourceCollection
    {
        $user = Auth::user();
        $mailAssignmentIds = Assignable::query()
            ->where('assignable_id', $user->target->id)
            ->where('assignable_type', Employee::class)
            ->pluck('mail_assignment_id')
            ->unique();

        $mailIds = MailAssignment::query()
            ->whereIn('id', $mailAssignmentIds)
            ->pluck('mail_id')
            ->unique();

        $mails = MailItem::
            whereIn('id', $mailIds)
            ->orderByDesc('created_at')
            ->get();


        return MailItemResource::collection($mails);
    }

    public function findById(int $id): ?MailItem
    {
        return MailItem::with(['sender', 'recipient', 'attachments', 'assignments', 'historyLogs', 'document', 'assignee'])->find($id);
    }

    public function findEmployeeById(int $id): ?Employee
    {
        return Employee::find($id);
    }

    public function create(array $data): MailItem
    {
        return DB::transaction(function () use ($data) {
            $mailItem = MailItem::create($data);
            if (isset($data['attachments']) && $data['attachments']) {
                foreach ($data['attachments'] as $attachment) {
                    $document = $this->document_service->createDocument($mailItem, $attachment, 'mail_items_attachments');
                    MailAttachment::create([
                        'mail_id' => $mailItem->id,
                        'file_path' => $document->document_path,
                        'file_name' => $document->document_title,
                        'file_type' => $document->document_type,
                        'file_size' => $document->document_size,
                    ]);
                }
            }
            return $mailItem->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'assignee']);
        });
    }

    public function update(MailItem $mailItem, array $data): MailItem
    {
        return DB::transaction(function () use ($mailItem, $data) {
            // Mise à jour des données de la note de service
            $mailItem->update($data);

            // Gestion du document
            $existingDocument = $mailItem->document()->first();

            if (isset($data['attachments']) && $data['attachments']) {
                foreach ($data['attachments'] as $attachment) {
                    $document = $this->document_service->updateDocument(
                        $existingDocument,
                        $mailItem,
                        $attachment,
                        'mail_items_attachments'
                    );
                    MailAttachment::create([
                        'mail_id' => $mailItem->id,
                        'file_path' => $document->document_path,
                        'file_name' => $document->document_title,
                        'file_type' => $document->document_type,
                        'file_size' => $document->document_size,
                    ]);
                }
            } elseif ($existingDocument) {
                $this->document_service->deleteDocument($existingDocument, 'mail_items_attachments');
                MailAttachment::where('mail_id', $mailItem->id)->delete();
            }

            return $mailItem->fresh(['attachments', 'sender', 'recipient', 'historyLogs', 'document', 'assignee']);
        });
    }

    public function delete(MailItem $mailItem): bool
    {
        return DB::transaction(function () use ($mailItem) {
            // Supprimer les pièces jointes (MailAttachment) d'abord
            $attachments = MailAttachment::where('mail_id', $mailItem->id)->get();
            foreach ($attachments as $attachment) {
                $document = $attachment->document()->first();
                if ($document) {
                    $this->document_service->deleteDocument($document, 'mail_items_attachments');
                }
                $attachment->delete();
            }
            $mailItemDocument = $mailItem->document()->first();
            if ($mailItemDocument) {
                $this->document_service->deleteDocument($mailItemDocument, 'mail_items_attachments');
            }

            $mailItem->historyLogs()->delete();
            $mailItem->assignments()->delete();
            $mailItem->treatments()->delete();

            return $mailItem->delete();
        });
    }


    public function findByReferenceCode(string $referenceCode): ?MailItem
    {
        $mailItem = MailItem::with(['attachments', 'historyLogs', 'sender', 'recipient', 'document', 'assignee'])
            ->where('reference_code', $referenceCode)->first();

        return $mailItem->fresh(['attachments', 'sender', 'recipient', 'historyLogs', 'document', 'assignee']);
    }

    public function findByUuid(string $uuid): MailItem
    {

        $mailItem = MailItem::with(['attachments', 'historyLogs', 'sender', 'recipient', 'document', 'assignee'])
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
}
