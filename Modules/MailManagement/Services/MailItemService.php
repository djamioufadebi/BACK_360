<?php

namespace Modules\MailManagement\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ReferenceCodeHelper;
use Illuminate\Support\Facades\Mail;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Enums\MailActionType;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\MailManagement\Services\MailHistoryLogService;
use Modules\MailManagement\Emails\MailSubmittedNotification;
use Modules\MailManagement\Repositories\Eloquent\MailItemRepository;
use Modules\MailManagement\Repositories\Eloquent\MailAssignmentRepository;
use Spatie\Permission\Contracts\Permission;

use function App\Helpers\generate_document_notation;

class MailItemService
{
    public function __construct(protected MailItemRepository $mail_repository, protected MailHistoryLogService $history_log_service, protected MailAssignmentRepository $mail_assignment_repository) {}

    public function getAllMails(Request $request)
    {
        return $this->mail_repository->all($request);
    }

    public function getAssignedToMeMails(Request $request)
    {
        return $this->mail_repository->getAssignedToMeMailItems($request);
    }

    protected function getPresidentAndPresidentInterimIds(): array
    {
        $presidentAndPresidentInterimIds = User::role(['president', 'interim-president'])->pluck('id')->toArray();
        return $presidentAndPresidentInterimIds;
    }

    /**
     * Envoie une notification aux présidents.
     */
    public function sendNotification(MailItem $mail_item)
    {
        $perm = Permission::findByName('assign_mailitems', 'web');
        $ids = User::permission($perm)->pluck('id')->toArray();

        $usersData = User::whereIn('id', $ids)->get();

        foreach ($usersData as $user) {
            if ($user->email) {
                Mail::to($user->email)->send(new MailSubmittedNotification($mail_item, $user));
            }
        }
    }

    public function getById(int $id): ?MailItem
    {
        $mail = $this->mail_repository->findById($id);
        return $mail->fresh(['attachments', 'sender', 'recipient', 'historyLogs', 'assignments', 'assignments.employees', 'assignments.departments', 'assignments.groups',  'assignments.creator', 'assignments.editor', 'treatments.creator', 'treatments.editor', 'mailNature', 'creator', 'editor']);
    }

    public function findEmployeeById(int $id): ?Employee
    {
        return $this->mail_repository->findEmployeeById($id);
    }

    public function createMail(array $data): MailItem
    {
        $generatedData = generateInternalReference($data['mail_type']);
        return DB::transaction(function () use ($data, $generatedData) {

            $data['year'] = now()->year;

            $data['internal_reference'] = $generatedData['reference'];
            $data['number'] = $generatedData['number'];

            if (isset($data['sender_uuid']) && !empty($data['sender_uuid'])) {
                $data['sender_id'] = $this->mail_repository->findContactByUuid($data['sender_uuid'])->id;
            }

            if (isset($data['recipient_uuid']) && !empty($data['recipient_uuid'])) {
                $data['recipient_id'] = $this->mail_repository->findContactByUuid($data['recipient_uuid'])->id;
            }

            if (isset($data['assigne_to_id']) && !empty($data['assigne_to_id'])) {
                $data['assigne_to_id'] = $this->mail_repository->findEmployeeById($data['assigne_to_id'])->id;
            }

            $mail = $this->mail_repository->create($data);

            // Log de la creation du mail
            $this->history_log_service->logAction(
                $mail,
                MailActionType::CREATED->value,
                [],
                'Courrier créé initialement.'
            );

            return $mail->fresh(['attachments', 'sender', 'recipient', 'historyLogs']);
        });
    }

    public function updateMail(MailItem $mail, array $data): MailItem
    {
        return DB::transaction(function () use ($mail, $data) {
            if (isset($data['sender_uuid']) && !empty($data['sender_uuid'])) {
                $data['sender_id'] = $this->mail_repository->findContactByUuid($data['sender_uuid'])->id;
            }
            if (isset($data['recipient_uuid']) && !empty($data['recipient_uuid'])) {
                $data['recipient_id'] = $this->mail_repository->findContactByUuid($data['recipient_uuid'])->id;
            }

            if (isset($data['assigne_to_uuid']) && !empty($data['assigne_to_uuid'])) {
                $data['assigne_to_id'] = $this->mail_repository->findEmployeeById($data['assigne_to_uuid'])->id;
            }

            $mail->update($data);

            // Log de la mise à jour du mail
            $this->history_log_service->logAction(
                $mail,
                MailActionType::UPDATED->value,
                [],
                'Courrier mis à jour.'
            );

            return $mail->fresh(['attachments', 'sender', 'recipient', 'historyLogs', 'assignee', 'submittedBy']);
        });
    }

    public function deleteMail(MailItem $mail): bool
    {
        return DB::transaction(function () use ($mail) {

            return $this->mail_repository->delete($mail);
        });
    }

    public function findByReferenceCode(string $referenceCode): ?MailItem
    {
        $mail = $this->mail_repository->findByReferenceCode($referenceCode);
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy', 'assignments']);
    }

    public function findByUuid(string $uuid): MailItem
    {
        $mail = $this->mail_repository->findByUuid($uuid);
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy', 'assignments', 'treatments.creator', 'treatments.editor', 'mailNature', 'creator', 'editor', 'assignments.employees', 'assignments.departments', 'assignments.groups']);
    }

    public function findContactByUuid(string $uuid): Contact
    {
        return $this->mail_repository->findContactByUuid($uuid);
    }

    public function submitMail(MailItem $mail_item): MailItem
    {

        return DB::transaction(function () use ($mail_item) {

            if (!$mail_item->is_submitted) {
                $mail_item->update(
                    [
                        'is_submitted' => true,
                        'submit_date' => now(),
                        'submitted_by' => auth()->user()->id,
                        'status' => 'submitted'
                    ]
                );
                $this->sendNotification($mail_item);
            } else {
                $mail_item->update(
                    [
                        'is_submitted' => false,
                        'submit_date' => null,
                        'submitted_by' => null,
                        'status' => 'indexed'
                    ]
                );
            }
            return $mail_item->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy']);
        });
    }

    public function disableMail(MailItem $mail): MailItem
    {
        if ($mail->is_active) {
            $mail->update(
                ['is_active' => false]
            );
        } else {
            $mail->update(
                ['is_active' => true]
            );
        }
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy']);
    }

    public function markAsRead(MailItem $mail): MailItem
    {
        if (!$mail->is_read) {
            $mail->update(['is_read' => true]);
        } else {
            $mail->update(['is_read' => false]);
        }

        // Log de la modification du statut de lecture
        $this->history_log_service->logAction(
            $mail,
            MailActionType::READ_STATUS_CHANGED->value,
            ['from' => $mail->is_read ? 'unread' : 'read', 'to' => $mail->is_read ? 'read' : 'unread'],
            'Statut de lecture modifié.'
        );
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy']);
    }

    /**
     * Clôture définitivement le cycle de traitement d'un courrier.
     */
    public function closeMail(MailItem $mail_item, array $data): MailItem
    {

        $decision = isset($data['decision']) ?? null;

        $mail_item->update([
            'status' => 'completed',
            'decision' => $decision,
        ]);

        $this->history_log_service->logAction(
            $mail_item,
            MailActionType::CLOSED->value,
            [
                'reason' => $decision,
                "clôturé par " . auth()->user()->first_name . " " . auth()->user()->last_name,
                'clôturé le ' . now()->format('Y-m-d H:i:s')
            ],
            "Le courrier a été clôturé."
        );

        return $mail_item;
    }

    /**
     * Retourne un courrier à l'affectateur précédent ou au président.
     */
    protected function getPresidentUser(): ?User
    {
        return User::role('president')->first();
    }

    // public function returnMail(MailItem $mailItem, array $data): MailItem
    // {
    //     return DB::transaction(function () use ($mailItem, $data) {
    //         $currentUser = auth()->user();
    //         if (!$currentUser || !$currentUser->target) {
    //             throw new \Exception("Utilisateur ou profil employé non trouvé.", 403);
    //         }
    //         $currentEmployee = $currentUser->target;

    //         $decision = $data['decision'] ?? 'Courrier retourné pour action/correction.';

    //         // 1. Trouver l'affectation active de l'utilisateur actuel pour CE courrier
    //         $currentAssignment = $mailItem->assignments()
    //             ->where('status', '!=', 'completed')
    //             ->where('status', '!=', 'returned') // Ne pas retourner une affectation déjà retournée
    //             ->where(function ($query) use ($currentEmployee) {

    //                 // A : L'utilisateur est directement assigné à cette affectation
    //                 $query->whereHas('employees', function ($subQuery) use ($currentEmployee) {
    //                     $subQuery->where('employees.id', $currentEmployee->id);
    //                 });

    //                 // B : L'utilisateur est le responsable du département assigné
    //                 if ($currentEmployee->department) {
    //                     $query->orWhereHas('departments', function ($subQuery) use ($currentEmployee) {
    //                         $subQuery->where('departments.id', $currentEmployee->department->id)
    //                                  ->where('departments.responsible_id', $currentEmployee->id);
    //                     });
    //                 }

    //                 // C : L'utilisateur est membre d'un groupe assigné
    //                 if ($currentEmployee->groups->isNotEmpty()) {
    //                     $query->orWhereHas('groups', function ($subQuery) use ($currentEmployee) {
    //                         $subQuery->whereIn('groups.id', $currentEmployee->groups->pluck('id'));
    //                     });
    //                 }
    //             })
    //             ->latest()
    //             ->first();

    //         // 2. Préparer les données de la NOUVELLE affectation
    //         $newAssignmentData = [
    //             'instructions' => $decision,
    //             'priority' => $mailItem->priority,
    //             'parent_id' => $currentAssignment->id, // On lie le retour à l'affectation d'origine
    //             'status' => 'pending', // Nouvelle affectation en attente
    //             // Les IDs (pas UUIDs) seront utilisés par le createAssignment
    //             'employees' => [], 
    //             'departments' => [],
    //             'groups' => [],
    //         ];

    //         // 3. Déterminer le(s) destinataire(s) du retour
    //         switch ($data['return_type']) {
    //             case 'specific':
    //                 // Retourner à des entités spécifiques (IDs déjà validés par le FormRequest)
    //                 $newAssignmentData['employees'] = $data['employee_ids'] ?? [];
    //                 $newAssignmentData['departments'] = $data['department_ids'] ?? [];
    //                 $newAssignmentData['groups'] = $data['group_ids'] ?? [];
    //                 break;

    //             case 'president':
    //                 $presidentUser = $this->getPresidentUser();
    //                 if (!$presidentUser || !$presidentUser->target) throw new \Exception("Rôle 'president' non trouvé ou non lié à un employé.");
    //                 $newAssignmentData['employees'] = [$presidentUser->target->id];
    //                 break;

    //             case 'assigner':
    //             default:
    //                 // Retourner à l'assignateur parent (le créateur de l'affectation actuelle)
    //                 $assigner = $currentAssignment->creator;
    //                 if (!$assigner || !$assigner->target) {
    //                     $assigner = $this->getPresidentUser(); // Fallback vers le président
    //                     if (!$assigner || !$assigner->target) throw new \Exception("Assignateur non trouvé et fallback 'president' échoué.");
    //                 }
    //                 $newAssignmentData['employees'] = [$assigner->target->id];
    //                 break;
    //         }

    //         // 4. Mettre à jour l'affectation actuelle (elle est maintenant "retournée")
    //         $currentAssignment->update([
    //             'status' => 'returned',
    //             'returned_at' => now(), // Assurez-vous d'avoir cette colonne
    //         ]);

    //         // 5. Mettre à jour le statut du courrier principal
    //         $mailItem->update([
    //             'status' => 'in_progress', // Le courrier est de retour "en cours" (ou 'returned')
    //             'decision' => $decision
    //         ]);

    //         // 6. Créer la nouvelle affectation de retour
    //         // On utilise le MailAssignmentService (injecté)
    //         $this->mail_assignment_repository->create($newAssignmentData, $mailItem);

    //         // 7. Logger l'action de retour
    //         $this->history_log_service->logAction(
    //             $mailItem, 
    //             MailActionType::RETURNED_FOR_CORRECTION->value, 
    //             ['reason' => $decision],
    //             "Courrier retourné par " . $currentUser->first_name
    //         );

    //         return $mailItem->fresh(['assignments.employees', 'assignments.departments', 'assignments.groups']);
    //     });
    // }
    public function returnMail(MailItem $mailItem, array $data): MailItem
    {
        return DB::transaction(function () use ($mailItem, $data) {
            $currentUser = auth()->user();

            $currentEmployee = $currentUser->target;
            $decision = $data['decision'] ?? null;
            $returnToPresident = $data['return_to_president'] ?? false;

            // 1. Trouver l'affectation active (celle qui a assigné le courrier à l'utilisateur actuel)
            // On cherche la dernière affectation où l'utilisateur actuel est le destinataire.
            $lastAssignmentToCurrentUser = $mailItem->assignments()
                ->where(function ($query) use ($currentEmployee, $currentUser) {
                    // Condition 1: Affectation directe à l'employé
                    $query->whereHas('employees', function ($subQuery) use ($currentEmployee) {
                        $subQuery->where('employees.id', $currentEmployee->id);
                    });

                    // Condition 2: Affectation à un département où l'utilisateur est le responsable
                    if ($currentEmployee->department) {
                        $query->orWhereHas('departments', function ($subQuery) use ($currentEmployee) {
                            $subQuery->where('departments.id', $currentEmployee->department->id)
                                ->where('departments.responsible_id', $currentEmployee->id);
                        });
                    }

                    // Condition 3: Affectation à un groupe dont l'utilisateur fait partie
                    if ($currentEmployee->groups->isNotEmpty()) {
                        $query->orWhereHas('groups', function ($subQuery) use ($currentEmployee) {
                            $subQuery->whereIn('groups.id', $currentEmployee->groups->pluck('id'));
                        });
                    }
                })
                ->latest()
                ->first();

            $targetUser = null;

            if ($returnToPresident) {
                $targetUser = $this->getPresidentUser();
            } else if ($lastAssignmentToCurrentUser && $lastAssignmentToCurrentUser->created_by) {
                // Retourner à l'affectateur de la dernière affectation
                $targetUser = $lastAssignmentToCurrentUser->created_by;
            } else {
                // retourner au président par défaut.
                $targetUser = $this->getPresidentUser();
            }

            // 2. Mettre à jour le statut du courrier
            $mailItem->update([
                'status' => 'returned',
                // 'returned_at' => now(),
                // 'returned_by' => $currentUser->id,
                'decision' => $decision
            ]);

            // 3. Clôturer l'affectation actuelle si elle existe et créer une nouvelle affectation
            if ($lastAssignmentToCurrentUser) {
                $lastAssignmentToCurrentUser->update([
                    'status' => 'returned',
                    // 'returned_at' => now(),
                    // 'returned_by' => $currentUser->id
                ]);
            }
            //dd($targetUser->target);    
            // Créer une nouvelle affectation pour le destinataire du retour
            $newAssignmentData = [
                'mail_item_id' => $mailItem->id,
                //'parent_id'       => $lastAssignmentToCurrentUser->id,
                'instructions' => "Courrier retourné pour . Raison: " . ($decision ?? "Non spécifié."),
                'priority' => $mailItem->priority,
                'status' => 'pending',
                'employees' => [$targetUser->target->id],
            ];

            $this->mail_assignment_repository->create($newAssignmentData, $mailItem);

            // 4. Logger l'événement dans l'historique
            $this->history_log_service->logAction(
                $mailItem,
                MailActionType::RETURNED->value,
                [
                    'reason' => $decision,
                    'returned_by' => $currentUser->first_name . " " . $currentUser->last_name,
                    'returned_to' => $targetUser->first_name . " " . $targetUser->last_name,
                    'returned_at' => now()->format('Y-m-d H:i:s')
                ],
                "Courrier retourné à " . $targetUser->first_name . " " . $targetUser->last_name . "."
            );

            return $mailItem->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy', 'assignments', 'assignments.employees', 'assignments.departments', 'assignments.groups']);
        });
    }
}
