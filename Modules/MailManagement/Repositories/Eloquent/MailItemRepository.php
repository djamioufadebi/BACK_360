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

        $query = MailItem::with(['sender', 'recipient', 'assignments', 'attachments', 'document'])->orderBy('created_at', 'desc');

        //indexed ou all
        if ($request->has('status') && $request->status == 'indexed' || $request->status == 'all') {
            $mails = $query->paginate($request->input('per_page', 15));
            return MailListResource::collection($mails);
        }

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

        $mails = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return MailListResource::collection($mails);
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

            
        return MailListResource::collection($mails);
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
                    if($attachment->documents) {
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
                    if($assignment->treatments){
                        foreach ($assignment->treatments as $treatment) {
                            if($treatment->documents){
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

    //l'ancien code
    // public function getUserMailStats(): array
    // {
    //     $user = Auth::user();
    //     // Si l'utilisateur n'est pas valide, on retourne des zéros.
    //     if (!$user) {
    //         return array_fill_keys(['indexed', 'submitted', 'assigned', 'in_progress', 'pending_validation', 'completed', 'archived'], 0);
    //     }

    //     $stats = [];

    //     // ===================================================================
    //     // Règle pour 'indexed' : visible par tous.
    //     // ===================================================================
    //     $stats['indexed'] = MailItem::count();

    //     // ===================================================================
    //     // Règle pour 'submitted' : visible uniquement par les présidents.
    //     // ===================================================================
    //     if ($user->hasAnyRole(['president', 'interim-president'])) {
    //                 $presidentCounts = MailItem::query()
    //                     ->whereIn('status', ['submitted', 'pending_validation'])
    //                     ->selectRaw("status, COUNT(*) as total")
    //                     ->groupBy('status')
    //                     ->pluck('total', 'status');
        
    //                 $stats['submitted'] = $presidentCounts->get('submitted', 0);
    //                 $stats['pending_validation'] = $presidentCounts->get('pending_validation', 0);
    //             } else {
    //                 $stats['submitted'] = 0;
    //                 $stats['pending_validation'] = 0;

    //     }

    //     // ===================================================================
    //     // Règle pour 'assigned' et 'in_progress' (pour l'assigné et le president.intérim Président)
    //     // ===================================================================
    //     $employeeId = $user->target->id ?? null;
    //     if ($employeeId) {
    //         // On construit une requête de base pour trouver les courriers assignés à l'utilisateur.
    //         $assignedMailsQuery = MailItem::whereHas('assignments', function ($assignmentQuery) use ($employeeId) {
    //             $assignmentQuery->where(function ($q) use ($employeeId) {
    //                 // a) L'utilisateur est directement assigné
    //                 $q->whereHas('employees', function ($employeeQuery) use ($employeeId) {
    //                     $employeeQuery->where('employees.id', $employeeId);
    //                 })
    //                 // b) OU l'utilisateur est responsable d'un département assigné
    //                 ->orWhereHas('departments', function ($departmentQuery) use ($employeeId) {
    //                     $departmentQuery->where('responsible_id', $employeeId);
    //                 });
    //             });
    //         });

    //         // On compte les courriers assignés à l'utilisateur pour chaque statut.
    //         $userCounts = (clone $assignedMailsQuery)
    //             ->selectRaw("status, COUNT(*) as total")
    //             ->groupBy('status')
    //             ->pluck('total', 'status');

    //         $stats['assigned'] = $userCounts->get('assigned', 0);
    //         $stats['in_progress'] = $userCounts->get('in_progress', 0);

    //     } else {
    //         $stats['assigned'] = 0;
    //         $stats['in_progress'] = 0;
    //     }

    //     // ===================================================================
    //     // Règle additionnelle pour 'in_progress' : le président voit tout.
    //     // ===================================================================
    //     if ($user->hasAnyRole(['president', 'interim-president'])) {
    //         // On écrase le compte personnel par le compte total.
    //         $stats['in_progress'] = MailItem::where('status', 'in_progress')->count();
    //     }

    //     // ===================================================================
    //     // Règle pour les statuts restants (completed, archived, etc.) :
    //     // Visibles uniquement si l'utilisateur a créé ou a été assigné au courrier.
    //     // ===================================================================
    //     $finalCounts = MailItem::query()
    //         ->where(function ($query) use ($user, $employeeId) {
    //             // Le courrier a été créé par moi
    //             $query->where('created_by', $user->id)
    //             // OU m'a été assigné à un moment donné
    //             ->orWhereHas('assignments.employees', function ($q) use ($employeeId) {
    //                 $q->where('employees.id', $employeeId);
    //             })
    //             ->orWhereHas('assignments.departments', function ($q) use ($employeeId) {
    //                 $q->where('responsible_id', $employeeId);
    //             });
    //         })
    //         ->selectRaw("status, COUNT(*) as total")
    //         ->groupBy('status')
    //         ->pluck('total', 'status');

    //     $stats['completed'] = $finalCounts->get('completed', 0);
    //     $stats['archived'] = $finalCounts->get('archived', 0);

    //     return $stats;
    // }






}
