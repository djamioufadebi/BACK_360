<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\MailManagement\Entities\MailItem;


interface MailAssignmentInterface
{
    public function all(Request $request, MailItem $mail): AnonymousResourceCollection;
    public function findById(int $id): ?MailAssignment;
    public function findByUuid(string $uuid): ?MailAssignment;
    public function create(array $data, MailItem $mail): MailAssignment;
    public function update(MailItem $mail, MailAssignment $assignment, array $data): MailAssignment;
    public function delete(MailItem $mail, MailAssignment $assignment): bool;
}
