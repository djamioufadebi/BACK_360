<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\MailManagement\Entities\MailItem;
use Modules\MailManagement\Entities\MailHistoryLog;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MailHistoryLogInterface
{
    public function getAll(Request $request);
    public function all(Request $request, MailItem $mail): AnonymousResourceCollection;
    public function findById(int $id): ?MailHistoryLog;
    public function findByUuid(string $uuid): ?MailHistoryLog;
    public function getByMailId(int $mailId): AnonymousResourceCollection;
    public function create(array $data, MailItem $mail): MailHistoryLog;
    public function update(MailItem $mail, MailHistoryLog $history_log, array $data): MailHistoryLog;
    public function delete(MailItem $mail, MailHistoryLog $history_log): bool;
}
