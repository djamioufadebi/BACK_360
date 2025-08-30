<?php

namespace Modules\VisitorManagement\Repositories\Contracts;

use Modules\VisitorManagement\Entities\Visitor;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface VisitorInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?Visitor;
    public function findByUuid(string $uuid): ?Visitor;
    public function create(array $data): Visitor;
    public function update(Visitor $visitor, array $data): Visitor;
    public function delete(Visitor $visitor): bool;
}

