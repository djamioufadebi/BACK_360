<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


interface MailAssignmentInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?MailAssignment;
    public function findByUuid(string $uuid): ?MailAssignment;
    public function create(array $data): MailAssignment;
    public function update(MailAssignment $assignment, array $data): MailAssignment;
    public function delete(MailAssignment $assignment): bool;
}
