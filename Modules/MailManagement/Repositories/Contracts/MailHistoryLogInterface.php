<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Modules\MailManagement\Entities\MailHistoryLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MailHistoryLogInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?MailHistoryLog;
    public function findByUuid(string $uuid): ?MailHistoryLog;
    public function create(array $data): MailHistoryLog;
    public function update(MailHistoryLog $log, array $data): MailHistoryLog;
    public function delete(MailHistoryLog $log): bool;
}
