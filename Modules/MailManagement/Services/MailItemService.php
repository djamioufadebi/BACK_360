<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Entities\MailItem;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\MailItemRepository;


class MailItemService
{
    public function __construct(protected MailItemRepository $mail_repository) {}

    public function getAllMails(Request $request)
    {
        return $this->mail_repository->all($request);
    }

    public function getById(int $id): ?MailItem
    {
        $mail = $this->mail_repository->findById($id);
        return $mail->fresh(['attachments', 'sender', 'recipient', 'assignments', 'historyLogs']);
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
        $mail = $this->mail_repository->create($data);

        return $mail->fresh(['attachments', 'sender', 'recipient', 'assignments', 'historyLogs']);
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
            $mail->update($data);
            return $mail->fresh(['attachments', 'sender', 'recipient', 'assignments', 'historyLogs']);
        });
    }

    public function deleteMail(MailItem $mail): bool
    {
        return DB::transaction(function () use ($mail) {
            $this->mail_repository->delete($mail);

            return true;
        });
    }

    public function findByReferenceCode(string $referenceCode): ?MailItem
    {
        $mail = $this->mail_repository->findByReferenceCode($referenceCode);
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'assignments', 'historyLogs']);
    }

    public function findByUuid(string $uuid): MailItem
    {
        $mail = $this->mail_repository->findByUuid($uuid);
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'assignments', 'historyLogs']);
    }

    public function findContactByUuid(string $uuid): Contact
    {
        return $this->mail_repository->findContactByUuid($uuid);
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
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'assignments', 'historyLogs']);
    }

    public function markAsRead(MailItem $mail): MailItem
    {
        if(!$mail->is_read) {
            $mail->update(['is_read' => true]);
        }
        else {
            $mail->update(['is_read' => false]);
        }
        return $mail->fresh(['document', 'attachments', 'sender', 'recipient', 'assignments', 'historyLogs']);
    }

   
}
