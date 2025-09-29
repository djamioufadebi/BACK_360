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
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\MailItemRepository;
use Modules\MailManagement\Repositories\Eloquent\MailAssignmentRepository;

class MailItemService
{
    public function __construct(protected MailItemRepository $mail_repository, protected MailHistoryLogService $history_log_service) {}

    public function getAllMails(Request $request)
    {
        return $this->mail_repository->all($request);
    }

    public function getAssignedMails()
    {
        return $this->mail_repository->getAssignedMailItems();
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
            Mail::to($user->email)->queue(new MailSubmittedNotification($mail_item, $user));
        }
    }

    public function getById(int $id): ?MailItem
    {
        $mail = $this->mail_repository->findById($id);
        return $mail->fresh(['attachments', 'sender', 'recipient','historyLogs', 'assignments']);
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
            
            // $this->history_log_service->logAction(
            //     $mail,
            //     MailActionType::DELETED->value,
            //     ['mail_subject' => $mail->subject],
            //     'Le courrier a été supprimé par ' . auth()->user()->first_name
            // );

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
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'historyLogs', 'submittedBy']);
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
        // Règle: On ne peut clôturer qu'un courrier dont le traitement est validé.
        $hasValidatedTreatment = $mail_item->treatments()->where('status', 'validated')->exists();

        if (!$hasValidatedTreatment) {
            throw new \Exception("Le courrier ne peut pas être clôturé sans un traitement validé.");
        }

        $mail_item->update([
            'status' => 'completed',
            // On pourrait ajouter des infos sur la clôture ici
        ]);

        $this->history_log_service->logAction(
            $mail_item, 
            MailActionType::CLOSED->value, 
            ['reason' => $data['reason'] ?? 'Traitement terminé.'],
            "Le courrier a été clôturé."
        );
        
        return $mail_item;
    }


    public function returnMailForCorrection(MailItem $mailItem, array $data): MailItem
    {

        return DB::transaction(function () use ($mailItem, $data) {
            $reason = $data['reason'];

            // Mettre à jour le statut du courrier principal
            $mailItem->update(['status' => 'in_progress']);

            // Mettre à jour le statut de la dernière affectation active
            $activeAssignment = $mailItem->assignments()->where('status', '!=', 'completed')->latest()->first();
            if ($activeAssignment) {
                $activeAssignment->update(['status' => 'in_progress']);
            }
            
            // Logger l'événement dans l'historique
            $this->history_log_service->logAction(
                $mailItem, 
                MailActionType::RETURNED_FOR_CORRECTION->value, 
                ['reason' => $reason],
                "Courrier retourné pour correction."
            );
        

            // Notifier les personnes concernées
            //$this->sendReturnNotification($mailItem, $reason);

            return $mailItem;
        });
    }


}
