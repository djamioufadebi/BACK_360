<?php

namespace Modules\MailManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Modules\MailManagement\Entities\MailItem;
use Modules\AccessManagement\Services\FileService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\MailManagement\Repositories\MailItemRepository;
use Modules\MailManagement\Repositories\Contracts\MailInterface;


class MailItemService
{
    public function __construct(protected MailItemRepository $repository, protected FileService $fileService) {}

    public function getAllMails(Request $request)
    {
        return $this->repository->getAllMails($request);
    }

    public function updateMail(MailItem $mail, array $data)
    {
        DB::beginTransaction();
        $mail->update($data);
        $this->logAction($mail->id, 'updated', 'Courriel mis à jour avec succès');
        DB::commit();
        return $mail->load(['sender', 'recipient', 'attachments', 'assignments', 'historyLogs']);
    }

    public function createMail(array $data)
    {
        DB::beginTransaction();

        $mailData = array_merge($data, ['created_by' => auth()->id()]);
        $mail = $this->repository->createMail($mailData);

        if (isset($data['attachments']) && !empty($data['attachments'])) {
            $this->handleAttachments($mail->id, $data['attachments']);
        }

        if (isset($data['assigned_to'])) {
            $this->repository->createAssignment($mail->id, $data['assigned_to'], $data['status'] ?? 'pending', $data['deadline'] ?? null);
        }

        $this->logAction($mail->id, 'created', 'Courriel créé avec succès');

        DB::commit();
        return $mail->load(['sender', 'recipient', 'attachments', 'assignments', 'historyLogs']);
    }

    protected function handleAttachments($mailId, array $attachments)
    {
        foreach ($attachments as $attachment) {
            if ($attachment instanceof UploadedFile) {
                $path = $this->fileService->storeFile($attachment, 'mails/attachments');
                $this->repository->attachFile($mailId, $path, $attachment->getClientOriginalName());
            }
        }
    }

    protected function logAction($mailId, string $action, string $remarks)
    {
        $this->repository->createHistoryLog($mailId, $action, auth()->id(), now(), $remarks);
    }

    public function deleteMail(string $uuid)
    {
        DB::beginTransaction();
        $mail = $this->repository->findMailByUuid($uuid);
        if (!$mail) {
            throw new ModelNotFoundException("Courriel with UUID {$uuid} not found.");
        }
        foreach ($mail->attachments as $attachment) {
            $this->fileService->deleteFile($attachment->file_path);
            $attachment->delete();
        }
        $mail->assignments()->delete();
        $mail->historyLogs()->delete();
        $mail->delete();
        DB::commit();
        return true;
    }
}
