<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Modules\AdministrativeManagement\Entities\MailItem;
use Modules\AdministrativeManagement\Entities\MailAssignment;
use Modules\AdministrativeManagement\Entities\MailHistoryLog;
use Modules\AdministrativeManagement\Entities\MailAttachment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MailInterface
{
    public function getAllMails(Request $request): AnonymousResourceCollection;
    public function create(array $data);
    public function update(MailItem $mail, array $data);
    public function delete(MailItem $mail);
    public function findByUuid(string $uuid);
    /*public function deleteAssignment(MailAssignment $assignment);
    public function deleteHistoryLog(MailHistoryLog $historyLog);
    public function deleteAttachment(MailAttachment $attachment);*/

    /*public function createAssignment($mailId, $assignedTo, $status, $deadline);
    public function createHistoryLog($mailId, $action, $doneBy, $doneAt, $remarks);
    public function attachFile($mailId, $filePath, $fileName);*/
}
