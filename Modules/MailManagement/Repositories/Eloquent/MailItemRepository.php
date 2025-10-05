<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\Assignable;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Entities\MailAttachment;
use Modules\MailManagement\Entities\MailHistoryLog;
use Modules\FileManagement\Services\DocumentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Transformers\MailItem\MailItemResource;
use Modules\MailManagement\Transformers\MailItem\MailListResource;
use Modules\MailManagement\Repositories\Contracts\MailItemInterface;

class MailItemRepository implements MailItemInterface
{

    public function __construct(protected DocumentService $document_service) {}
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        //En fonction de l'utilisateur connecté, on récupère les courriers qui lui sont assignés
        $query = MailItem::orderBy('created_at', 'desc');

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

        return MailListResource::collection($mails);
    }

    public function getAssignedMailItems(Request $request) : AnonymousResourceCollection // On passe la requête pour la pagination
    {
        $user = Auth::user();
        $employeeId = $user->target->id; 

        $mails = MailItem::query()
            // On veut charger les relations en avance pour éviter les problèmes N+1
            ->with([
                'sender', 
                'recipient', 
                'assignments.employees', 
                'assignments.departments'
            ])
            
            // La clause principale qui filtre les courriers pertinents
            ->where(function ($query) use ($user, $employeeId) {
                
                // Condition 1: Le courrier m'est assigné (directement ou via mon département)
                $query->whereHas('assignments', function ($assignmentQuery) use ($employeeId) {
                    $assignmentQuery->where('status', '!=', 'completed') // On ne prend que les affectations actives
                        ->where(function ($q) use ($employeeId) {
                            // a) Je suis directement dans la liste des employés assignés
                            $q->whereHas('employees', function ($employeeQuery) use ($employeeId) {
                                $employeeQuery->where('employees.id', $employeeId);
                            })
                            // b) OU je suis le responsable d'un des départements assignés
                            ->orWhereHas('departments', function ($departmentQuery) use ($employeeId) {
                                $departmentQuery->where('responsible_id', $employeeId);
                            });
                        });
                });

                // Condition 2: Le courrier a été affecté par moi (ET j'ai le rôle 'president')
                if ($user->hasRole(['president', 'interim-president'])) {
                    $query->orWhereHas('assignments', function ($assignmentQuery) use ($user) {
                        $assignmentQuery->where('created_by', $user->id);
                    });
                }
            })
            ->latest() // Raccourci pour orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));

        // Le repository retourne l'objet paginateur. Le contrôleur s'occupera de la ressource.
        return MailListResource::collection($mails);
    }

    // public function getAssignedMailItems(): AnonymousResourceCollection
    // {
    //     $user = Auth::user();

    //     $userRole = $user->hasAnyRole(['admin', 'super_admin', 'president', 'interim_president']);
    //     if ($userRole) {
    //         return MailListResource::collection(MailItem::orderByDesc('created_at')->get());
    //     }
    //     $mailAssignmentIds = Assignable::query()
    //         ->where('assignable_id', $user->target->id)
    //         ->where('assignable_type', Employee::class)
    //         ->pluck('mail_assignment_id')
    //         ->unique();

    //     $mailIds = MailAssignment::query()
    //         ->whereIn('id', $mailAssignmentIds)
    //         ->pluck('mail_id')
    //         ->unique();

    //     $mails = MailItem::whereIn('id', $mailIds)
    //         ->orderByDesc('created_at')
    //         ->get();


    //     return MailListResource::collection($mails);
    // }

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

    public function getUserMailStats(): array
    {
        $user = Auth::user();
        $employeeId = $user->target->id ?? null; // si relation user -> employee

        // Récupérer les IDs des courriers liés à l’utilisateur via mail_assignments/assignables
        $assignedMailIds = DB::table('mail_assignments')
            ->join('assignables', 'mail_assignments.id', '=', 'assignables.mail_assignment_id')
            ->where('assignables.assignable_type', '=', Employee::class)
            ->where('assignables.assignable_id', '=', $employeeId)
            ->pluck('mail_assignments.mail_id')
            ->toArray();

      
        $counts = MailItem::query()
            ->where(function ($q) use ($user, $employeeId, $assignedMailIds) {
                $q->where('created_by', $user->id);

                if (!empty($assignedMailIds)) {
                    $q->orWhereIn('id', $assignedMailIds);
                }
            })
            ->selectRaw("status, COUNT(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'indexed'     => $counts->get('indexed', 0),
            'submited'    => $counts->get('submited', 0),
            'assigned'    => $counts->get('assigned', 0),
            'in_progress' => $counts->get('in_progress', 0),
            'completed'   => $counts->get('completed', 0),
            'archived'    => $counts->get('archived', 0),
        ];
    }
}
