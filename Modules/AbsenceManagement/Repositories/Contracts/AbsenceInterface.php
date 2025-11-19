<?php

namespace Modules\AbsenceManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\AbsenceManagement\Entities\Absence;
use Modules\AbsenceManagement\Transformers\AbsenceResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface AbsenceInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function myAbsence(Request $request): AnonymousResourceCollection;
    public function teamAbsences(Request $request): AnonymousResourceCollection;

    public function findByUuid(string $uuid): Absence;
    public function findById(int $id): ?Absence;

    public function create(array $data): Absence;
    public function update(Absence $absence, array $data): Absence;
    public function delete(Absence $absence): bool;
}