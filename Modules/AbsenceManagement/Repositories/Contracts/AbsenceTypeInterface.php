<?php

namespace Modules\AbsenceManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\AbsenceManagement\Entities\AbsenceType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface AbsenceTypeInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findByUuid(string $uuid): AbsenceType;
    public function create(array $data): AbsenceType;
    public function update(AbsenceType $type, array $data): AbsenceType;
    public function delete(AbsenceType $type): bool;
    public function findById(int $id): ?AbsenceType;

}