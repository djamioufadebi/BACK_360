<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ReferenceCodeHelper;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Enums\MailActionType;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\MailManagement\Services\MailHistoryLogService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\MailItemRepository;


class MailItemService
{
    public function __construct(protected MailItemRepository $mail_repository, protected MailHistoryLogService $history_log_service) {}

    public function getAllMails(Request $request)
    {
        return $this->mail_repository->all($request);
    }

    public function getById(int $id): ?MailItem
    {
        $mail = $this->mail_repository->findById($id);
        return $mail->fresh(['attachments', 'sender', 'recipient', 'assignments', 'historyLogs', 'assignee']);
    }

    public function findEmployeeById(int $id): ?Employee
    {
        return $this->mail_repository->findEmployeeById($id);
    }

    public function createMail(array $data): MailItem
    {
        return DB::transaction(function () use ($data) {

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

            return $mail->fresh(['attachments', 'sender', 'recipient', 'assignments', 'historyLogs', 'assignee']);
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

            return $mail->fresh(['attachments', 'sender', 'recipient', 'assignments', 'historyLogs', 'assignee', 'submittedBy']);
        });
    }

    public function deleteMail(MailItem $mail): bool
    {
        return DB::transaction(function () use ($mail) {
            $this->mail_repository->delete($mail);

            // Log de la suppression du mail
            $this->history_log_service->logAction(
                $mail,
                MailActionType::DELETED->value,
                [],
                'Courrier supprimé.'
            );

            return true;
        });
    }

    public function findByReferenceCode(string $referenceCode): ?MailItem
    {
        $mail = $this->mail_repository->findByReferenceCode($referenceCode);
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'assignments', 'historyLogs', 'submittedBy']);
    }

    public function findByUuid(string $uuid): MailItem
    {
        $mail = $this->mail_repository->findByUuid($uuid);
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'assignments', 'historyLogs', 'submittedBy']);
    }

    public function findContactByUuid(string $uuid): Contact
    {
        return $this->mail_repository->findContactByUuid($uuid);
    }


    public function submitMail(MailItem $mail): MailItem
    {
        $mail->update(
            [
            'is_submitted' => true,
            'submit_date' => now(),
            'submitted_by' => auth()->user()->id,
            'status' => 'submitted'
            ]
        );
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'assignments', 'historyLogs', 'submittedBy']);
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
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'assignments', 'historyLogs', 'submittedBy']);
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
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'assignments', 'historyLogs', 'submittedBy']);
    }

   
}
