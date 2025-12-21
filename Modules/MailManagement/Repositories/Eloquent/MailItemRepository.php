<?php

namespace Modules\MailManagement\Repositories\Eloquent;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Enums\MailStatus;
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
        $query = MailItem::with(['sender', 'recipient', 'assignments.employees','assignments.departments',
            'assignments.groups', 'attachments', 'document', 'mailNature'])->orderBy('created_at', 'desc');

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

        $query = $this->applyDynamicSearch($query, $request, $searchableColumns);

        $mail_items = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return MailListResource::collection($mail_items);
    }

    public function getAssignedToMeMailItems(Request $request): AnonymousResourceCollection
    {
        $user = Auth::user();
        $employeeId = $user->target->id;
        $mails = MailItem::query()
            // On veut charger les relations en avance pour éviter les problèmes N+1
            ->with([
                'sender',
                'recipient',
                'assignments.employees',
                'assignments.departments',
                'assignments.groups'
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
                                })

                                // c) OU j'appartiens d'un des groupes assignés
                                ->orWhereHas('groups', function ($groupQuery) use ($employeeId) {
                                    $groupQuery->whereHas('employees', function ($employeeQuery) use ($employeeId) {
                                        $employeeQuery->where('employees.id', $employeeId);
                                    });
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


        return MailListResource::collection($mails);
    }

    public function findById(int $id): ?MailItem
    {
        return MailItem::with(['sender', 'recipient', 'attachments', 'assignments', 'historyLogs', 'document', 'assignee', 'creator', 'editor', 'mailNature'])->find($id);
    }

    public function findEmployeeById(int $id): ?Employee
    {
        return Employee::find($id);
    }

    public function create(array $data): MailItem
    {
        return DB::transaction(function () use ($data) {
            $mailItem = MailItem::create($data);
            Log::info($data);
            if (isset($data['attachments'])) {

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

            // 1. Charger en avance les relations qui ont des dépendances physiques (fichiers)
            $mailItem->load('attachments', 'document', 'assignments.treatments.attachments.documents');

            // 2. Supprimer les documents physiques
            // 2a. Documents des pièces jointes
            if ($mailItem->attachments) {
                foreach ($mailItem->attachments as $attachment) {
                    if ($attachment->documents) {
                        foreach ($attachment->documents as $document) {
                            $this->document_service->deleteDocument($document);
                        }
                    }
                }
            }

            // 2b. Document(s) principal(aux) du courrier
            if ($mailItem->document) {
                foreach ($mailItem->document as $doc) {
                    $this->document_service->deleteDocument($doc);
                }
            }

            // 2c. Documents des traitements (en passant par les affectations)
            if ($mailItem->assignments) {
                foreach ($mailItem->assignments as $assignment) {
                    if ($assignment->treatments) {
                        foreach ($assignment->treatments as $treatment) {
                            if ($treatment->documents) {
                                foreach ($treatment->documents as $document) {
                                    $this->document_service->deleteDocument($document);
                                }
                            }
                        }
                    }
                }
            }

            // 3. Détacher les relations Many-to-Many (table pivot 'assignables')
            foreach ($mailItem->assignments as $assignment) {
                $assignment->employees()->detach();
                $assignment->departments()->detach();
            }

            // On supprime les enfants des enfants d'abord...
            foreach ($mailItem->assignments as $assignment) {
                foreach ($assignment->treatments as $treatment) {
                    // On supprime les pièces jointes du traitement
                    $treatment->attachments()->delete();
                }
                // Puis les traitements eux-mêmes
                $assignment->treatments()->delete();
            }

            $mailItem->attachments()->delete();
            $mailItem->assignments()->delete();
            $mailItem->historyLogs()->delete();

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

        $mailItem = MailItem::with(['attachments', 'historyLogs', 'sender', 'recipient', 'document', 'assignee', 'assignments.employees', 'assignments.departments', 'assignments.groups', 'creator', 'editor', 'mailNature'])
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

        // Si l'utilisateur n'est pas valide, on retourne des zéros pour tous les statuts.
        if (!$user) {
            return array_fill_keys(['indexed', 'submitted', 'assigned', 'in_progress', 'pending_validation', 'completed', 'archived'], 0);
        }

        // Initialisation de tous les compteurs à zéro
        $stats = array_fill_keys(['indexed', 'submitted', 'assigned', 'in_progress', 'pending_validation', 'completed', 'archived'], 0);
        $employeeId = $user->target->id ?? null;
        $isPresident = $user->hasAnyRole(['president', 'interim-president']);

        // ===================================================================
        // Logique pour le Président (et intérim-président) : Vue globale de tous les statuts.
        // ===================================================================
        if ($isPresident) {
            // 'indexed' représente le total de tous les courriers, visible par tous (y compris le président)
            $stats['indexed'] = MailItem::count();

            // Requête unique pour obtenir tous les statuts (sauf 'indexed') et leurs comptes pour le président
            $allMailCounts = MailItem::query()
                // On pourrait ajouter ->whereNotNull('status') si certains items n'ont pas de status
                ->selectRaw("status, COUNT(*) as total")
                ->groupBy('status')
                ->pluck('total', 'status');

            // Attribution des comptes globaux pour chaque statut au président
            $stats['submitted'] = $allMailCounts->get('submitted', 0);
            $stats['assigned'] = $allMailCounts->get('assigned', 0);
            $stats['in_progress'] = $allMailCounts->get('in_progress', 0);
            $stats['pending_validation'] = $allMailCounts->get('pending_validation', 0);
            $stats['completed'] = $allMailCounts->get('completed', 0);
            $stats['archived'] = $allMailCounts->get('archived', 0);
        }
        // ===================================================================
        // Logique pour les Employés (non-présidents) : Vue restreinte par affectation.
        // ===================================================================
        else {
            // 'indexed' est le total de tous les courriers, visible par tous.
            $stats['indexed'] = MailItem::count();

            // Pour les employés, on calcule seulement si $employeeId est valide
            if ($employeeId) {
                // Requête de base pour trouver les courriers liés à l'utilisateur (créés ou assignés à lui/son département)
                $employeeRelevantMailQuery = MailItem::query()
                    ->where(function ($query) use ($user, $employeeId) {
                        // Condition 1: Le courrier a été créé par l'utilisateur
                        $query->where('created_by', $user->id)
                            // Condition 2: OU l'utilisateur est directement assigné à ce courrier
                            ->orWhereHas('assignments.employees', function ($q) use ($employeeId) {
                                $q->where('employees.id', $employeeId);
                            })
                            // Condition 3: OU l'utilisateur est responsable d'un département auquel le courrier est assigné
                            ->orWhereHas('assignments.departments', function ($q) use ($employeeId) {
                                $q->where('responsible_id', $employeeId);
                            })
                            // Condition 4: OU l'utilisateur appartient à un groupe auquel le courrier est assigné
                            ->orWhereHas('assignments.groups', function ($q) use ($employeeId) {
                                $q->whereHas('employees', function ($employeeQuery) use ($employeeId) {
                                    $employeeQuery->where('employees.id', $employeeId);
                                });
                            });
                        // ICI, il n'y a PAS de condition pour voir les courriers assignés à D'AUTRES employés
                        // car la logique est explicitement "si ce n'est pas à lui, on ne compte pas".
                    });

                // Compter les courriers liés pour chaque statut pour l'employé
                $employeeCounts = (clone $employeeRelevantMailQuery)
                    ->selectRaw("status, COUNT(*) as total")
                    ->groupBy('status')
                    ->pluck('total', 'status');

                // Attribution des comptes spécifiques à l'employé
                $stats['submitted'] = $employeeCounts->get('submitted', 0);
                $stats['assigned'] = $employeeCounts->get('assigned', 0);
                $stats['in_progress'] = $employeeCounts->get('in_progress', 0);
                $stats['pending_validation'] = $employeeCounts->get('pending_validation', 0);
                $stats['completed'] = $employeeCounts->get('completed', 0);
                $stats['archived'] = $employeeCounts->get('archived', 0);
            }
        }

        return $stats;
    }

    public function finaliseOutgoing(MailItem $mail_item, array $data): MailItem
    {
        $data['decision'] = $this->buildFinaliseDecisionMessage($data);

        $mail_item->update($data);

        return $mail_item->fresh([
            'attachments',
            'sender',
            'recipient',
            'historyLogs',
            'document',
            'assignee',
            'deliveryDocumentAttachment',
        ]);
    }

    protected function buildFinaliseDecisionMessage(array $data): string
    {
        $parts = [];
        if (!empty($data['delivery_document_ref'])) {
            $parts[] = "Décharge #" . $data['delivery_document_ref'];
        }
        if (!empty($data['delivery_document_date'])) {
            try {
                $parts[] = "du " . \Carbon\Carbon::parse($data['delivery_document_date'])->format('d/m/Y');
            } catch (\Throwable $e) {
                // on ignore si non parsable
            }
        }
        if (!empty($data['delivery_document_note'])) {
            $parts[] = "Note: " . $data['delivery_document_note'];
        }
        return trim(implode(' ', $parts)) ?: 'Finalisé avec décharge.';
    }


    public function storeAttachmentFor(MailItem $mailItem, UploadedFile $file): MailAttachment
    {
        return DB::transaction(function () use ($mailItem, $file) {
            $doc = $this->document_service->createDocument(
                $mailItem,
                $file,
                'mail_items_delivery_documents'
            );

            return MailAttachment::create([
                'mail_id'   => $mailItem->id,
                'file_path' => $doc->document_path,
                'file_name' => $doc->document_title,
                'file_type' => $doc->document_type,
                'file_size' => $doc->document_size,
            ]);
        });
    }

    public function addResponseAttachments(MailItem $mailItem, array $data): void
    {
        DB::transaction(function () use ($mailItem, $data) {
            foreach ($data['attachments'] as $file) {

                $doc = $this->document_service->createDocument(
                    $mailItem,
                    $file,
                    'mail_items_attachments'
                );

                MailAttachment::create([
                    'mail_id'        => $mailItem->id,
                    'file_path'      => $doc->document_path,
                    'file_name'      => $doc->document_title,
                    'file_type'      => $doc->document_type,
                    'file_size'      => $doc->document_size,
                    'attachment_type' => $data['attachment_type'],
                    'attachment_type_name' => $data['attachment_type_name'],
                ]);
            }
        });
    }

    public function returnMailForCorrection(MailItem $mailItem, array $data): MailItem
    {
        $data['status'] = 'draft';
        $data['return_reason'] = $data['return_reason'] ?? null;
        $data['returned_by'] = auth()->user()->id;
        $data['returned_at'] = now();
        $mailItem->update($data);
        return $mailItem->fresh(['attachments', 'historyLogs', 'sender', 'recipient', 'document', 'assignee', 'assignments.employees', 'assignments.departments', 'assignments.groups', 'creator', 'editor', 'mailNature']);
    }   

}
