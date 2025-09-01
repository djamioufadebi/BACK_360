<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Modules\MailManagement\Entities\Contact;
use Modules\MailManagement\Entities\MailItem;
use Modules\AccessManagement\Services\FileService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\MailItemRepository;


class MailItemService
{
    public function __construct(protected MailItemRepository $mail_repository, protected FileService $fileService) {}

    public function getAllMails(Request $request)
    {
        return $this->mail_repository->all($request);
    }

    public function getById(int $id): ?MailItem
    {
        return $this->mail_repository->findById($id);
    }

    public function createMail(array $data): MailItem
    {
        if (isset($data['sender_uuid']) && !empty($data['sender_uuid'])) {
            $data['sender_id'] = $this->mail_repository->findContactByUuid($data['sender_uuid'])->id;
        }
        if (isset($data['recipient_uuid']) && !empty($data['recipient_uuid'])) {
            $data['recipient_id'] = $this->mail_repository->findContactByUuid($data['recipient_uuid'])->id;
        }

        if (isset($data['attachments']) && !empty($data['attachments'])) {
            $data['attachments'] = array_map(function ($attachment) {
                return $attachment->getClientOriginalName();
            }, $data['attachments']);
        }

        $mail = $this->mail_repository->create($data);

        if (isset($data['attachments']) && !empty($data['attachments'])) {
            $this->handleAttachments($mail, $data['attachments']);
        }
        return $mail;
    }

    public function updateMail(MailItem $mail, array $data): MailItem
    {
        if (isset($data['sender_uuid']) && !empty($data['sender_uuid'])) {
            $data['sender_id'] = $this->mail_repository->findContactByUuid($data['sender_uuid'])->id;
        }
        if (isset($data['recipient_uuid']) && !empty($data['recipient_uuid'])) {
            $data['recipient_id'] = $this->mail_repository->findContactByUuid($data['recipient_uuid'])->id;
        }

        $mail->update($data);
        return $mail;
    }

    public function deleteMail(MailItem $mail): bool
    {
        $this->mail_repository->delete($mail);

        return true;
    }

    public function findByReferenceCode(string $referenceCode): ?MailItem
    {
        return $this->mail_repository->findByReferenceCode($referenceCode);
    }

    public function findByUuid(string $uuid): MailItem
    {
        return $this->mail_repository->findByUuid($uuid);
    }

    public function findContactByUuid(string $uuid): Contact
    {
        return $this->mail_repository->findContactByUuid($uuid);
    }


    protected function handleAttachments(MailItem $mail, array $attachments) : MailItem
    {
        foreach ($attachments as $attachment) {
            $path = $this->fileService->storeFile($attachment, 'mails/attachments');
            $this->mail_repository->attachFile($mail->id, $path, $attachment->getClientOriginalName());
        }
        return $mail;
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
        return $mail;
    }

    public function markAsRead(MailItem $mail): MailItem
    {
        if(!$mail->is_read) {
            $mail->update(['is_read' => true]);
        }
        else {
            $mail->update(['is_read' => false]);
        }
        return $mail;
    }

    /*public function getAllMails(Request $request) : AnonymousResourceCollection
    {
        return $this->repository->getAllMails($request);
    }

    public function updateMail(MailItem $mail, array $data) : MailItem
    {
        $mail->update($data);
        $this->logAction($mail->id, 'updated', 'Courriel mis à jour avec succès');
        return $mail->load(['attachments', 'sender', 'recipient', 'assignments', 'historyLogs']);
    }

    public function createMail(array $data): MailItem
    {
        $mail = $this->repository->create($data);

        if (isset($data['attachments']) && !empty($data['attachments'])) {
            $mail = $this->handleAttachments($mail, $data['attachments']);
        }

        if (isset($data['assigned_to'])) {
            $mail->assignments()->create([
                'assigned_to' => $data['assigned_to'],
                'status' => $data['status'] ?? 'pending',
                'deadline' => $data['deadline'] ?? null,
            ]);
        }

        $this->logAction($mail->id, 'created', 'Courriel créé avec succès');

        return $mail->load(['attachments', 'sender', 'recipient', 'assignments', 'historyLogs']);
    }

    protected function handleAttachments(MailItem $mail, array $attachments) : MailItem
    {
        foreach ($attachments as $attachment) {
            if ($attachment instanceof UploadedFile) {
                $path = $this->fileService->storeFile($attachment, 'mails/attachments');
                $this->repository->attachFile($mail->id, $path, $attachment->getClientOriginalName());
            }
        }
        return $mail;
    }

    protected function logAction(int $mailId, string $action, string $remarks)
    {
        $this->repository->createHistoryLog($mailId, $action, auth()->id(), now(), $remarks);
    }

    public function deleteMail(MailItem $mail) : bool
    {
        foreach ($mail->attachments as $attachment) {
            $this->fileService->deleteFile($attachment->file_path);
            $this->repository->deleteAttachment($attachment);
        }
        foreach ($mail->assignments as $assignment) {
            $this->repository->deleteAssignment($assignment);
        }
        foreach ($mail->historyLogs as $historyLog) {
            $this->repository->deleteHistoryLog($historyLog);
        }
        $mail->delete();
        $mail->delete();
        return true;
    }*/
}
