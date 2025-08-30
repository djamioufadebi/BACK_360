<?php

namespace Modules\VisitorManagement\Repositories\Contracts;

use Modules\VisitorManagement\Entities\Visit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface VisitInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?Visit;
    public function findByUuid(string $uuid): ?Visit;
    public function create(array $data): Visit;
    public function update(Visit $visit, array $data): Visit;
    public function delete(Visit $visit): bool;
}

