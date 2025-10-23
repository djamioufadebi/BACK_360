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
        $usersData = User::whereIn('id', $this->getPresidentAndPresidentInterimIds())->get();

        foreach ($usersData as $user) {
            if($user->email) {
                Mail::to($user->email)->send(new MailSubmittedNotification($mail_item, $user));
            }
        }
    }

    public function getById(int $id): ?MailItem
    {
        $mail = $this->mail_repository->findById($id);
        return $mail->fresh(['attachments', 'sender', 'recipient','historyLogs', 'assignments', 'treatments', 'mailNature']);
    }

    public function findEmployeeById(int $id): ?Employee
    {
        return $this->mail_repository->findEmployeeById($id);
    }

    public function createMail(array $data): MailItem
    {
        return DB::transaction(function () use ($data) {
 
            $data['year'] = now()->year;

            $data['internal_reference'] = generateInternalReference($data['mail_type']);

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
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy', 'assignments', 'assignments.employees', 'assignments.departments', 'assignments.groups' ]);
    }

    public function findContactByUuid(string $uuid): Contact
    {
        return $this->mail_repository->findContactByUuid($uuid);
    }


    public function submitMail(MailItem $mail_item): MailItem
    {

        return DB::transaction(function () use ($mail_item) {
        
           if(!$mail_item->is_submitted) {
                $mail_item->update(
                    [
                    'is_submitted' => true,
                    'submit_date' => now(),
                    'submitted_by' => auth()->user()->id,
                    'status' => 'submitted'
                    ]
                );
                $this->sendNotification($mail_item);
            }
            else {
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
        if($mail->is_active) {
            $mail->update(
                ['is_active' => false]
            );
        }
        else {
            $mail->update(
                ['is_active' => true]
            );
        }
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy']);
    }

    public function markAsRead(MailItem $mail): MailItem
    {
        if(!$mail->is_read) {
            $mail->update(['is_read' => true]);
        }
        else {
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

        $decision = isset($data['decision']) ?? null ;

        $mail_item->update([
            'status' => 'completed',
            'decision' => $decision,
        ]);

        $this->history_log_service->logAction(
            $mail_item, 
            MailActionType::CLOSED->value, 
            ['reason' => $decision,
            "clôturé par " . auth()->user()->first_name . " " . auth()->user()->last_name,
            'clôturé le ' . now()->format('Y-m-d H:i:s')],
            "Le courrier a été clôturé."
        );
        
        return $mail_item;
    }

    protected function getPresidentUser(): ?User
    {
        return User::role('president')->first();
    }


    /**
     * Retourne un courrier à l'affectateur précédent ou au président.
     */
    /**
     * Retourne un courrier à l'affectateur précédent ou au président.
     */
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



    // public function returnMailForCorrection(MailItem $mailItem, array $data): MailItem
    // {
    //     return DB::transaction(function () use ($mailItem, $data) {
    //         $decision = isset($data['decision']) ?? null;

    //         // Mettre à jour le courrier
    //         $mailItem->update([
    //             'status' => 'returned',
    //             'decision' => $decision,
    //             // 'returned_at' => now(),
    //             // 'returned_by' => auth()->user()->id
    //         ]);

    //         // Mettre à jour le statut de la dernière affectation active
    //         //est-ce qu'il faut mettre à jour l'affectation ou créer une nouvelle affectation fille ?
    //         $activeAssignment = $mailItem->assignments()->where('status', '!=', 'completed')->latest()->first();
    //         if ($activeAssignment) {
    //             $activeAssignment->update(['status' => 'returned']);
    //         }


    //         // oui recuperer l'affectation parente
    //         // $childAssignmentData = [
    //         //     'mail_id'    => $parentAssignment->mail_id,
    //         //     'parent_id'       => $parentAssignment->id,
    //         //     'instructions'    => $data['instructions'] ?? $parentAssignment->instructions,
    //         //     'deadline'        => $data['deadline'] ?? $parentAssignment->deadline,
    //         //     'priority'        => $data['priority'] ?? $parentAssignment->priority,
    //         // ];
            
    //         // Logger l'événement dans l'historique
    //         $this->history_log_service->logAction(
    //             $mailItem, 
    //             MailActionType::RETURNED_FOR_CORRECTION->value, 
    //             ['decision' => $decision,
    //             "retourné par " . auth()->user()->first_name . " " . auth()->user()->last_name,
    //             'retourné le ' . now()->format('Y-m-d H:i:s')],
    //             "Courrier retourné pour correction/validation"
    //         );
    

    //         return $mailItem->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy', 'assignments', 'assignments.employees', 'assignments.departments', 'assignments.groups']);
    //     });
    // }


}
