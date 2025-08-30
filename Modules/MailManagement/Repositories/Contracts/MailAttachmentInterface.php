<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Modules\MailManagement\Entities\MailAttachment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MailAttachmentInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?MailAttachment;
    public function findByUuid(string $uuid): ?MailAttachment;
    public function create(array $data): MailAttachment;
    public function update(MailAttachment $attachment, array $data): MailAttachment;
    public function delete(MailAttachment $attachment): bool;
}