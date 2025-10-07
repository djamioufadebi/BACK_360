<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Modules\MailManagement\Entities\MailItem;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MailItemInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?MailItem;
    public function create(array $data): MailItem;
    public function update(MailItem $mailItem, array $data): MailItem;
    public function delete(MailItem $mailItem): bool;
    public function findByReferenceCode(string $referenceCode): ?MailItem;

    public function getAssignedToMeMailItems(Request $request): AnonymousResourceCollection;

}
