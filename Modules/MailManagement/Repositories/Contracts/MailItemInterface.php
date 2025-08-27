<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Modules\MailManagement\Entities\MailItem;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Entities\MailHistoryLog;
use Modules\MailManagement\Entities\MailAttachment;

interface MailItemInterface
{
    public function getAllMails(Request $request): AnonymousResourceCollection;
    public function createMail(array $data): MailItem;
    public function updateMail(MailItem $mail, array $data): MailItem;
    public function deleteMail(MailItem $mail): bool;
    public function findMailByUuid(string $uuid): MailItem;
    public function createAssignment($mailId, $assignedTo, $status, $deadline): MailAssignment;
    public function createHistoryLog($mailId, $action, $doneBy, $doneAt, $remarks): MailHistoryLog;
    public function deleteAssignment(MailAssignment $assignment): bool;
    public function deleteHistoryLog(MailHistoryLog $historyLog): bool;
    public function deleteAttachment(MailAttachment $attachment): bool;
}
