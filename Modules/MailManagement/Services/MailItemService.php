<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Modules\MailManagement\Entities\MailItem;
use Modules\AccessManagement\Services\FileService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Repositories\Eloquent\MailItemRepository;


class MailItemService
{
    public function __construct(protected MailItemRepository $repository, protected FileService $fileService) {}

    public function getAllMails(Request $request) : AnonymousResourceCollection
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
        $mail = $this->repository->createMail($data);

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
    }
}
