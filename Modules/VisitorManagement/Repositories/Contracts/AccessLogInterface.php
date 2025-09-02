<?php

namespace Modules\VisitorManagement\Repositories\Contracts;

use Modules\VisitorManagement\Entities\AccessLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface AccessLogInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?AccessLog;
    public function findByUuid(string $uuid): ?AccessLog;
    public function create(array $data): AccessLog;
    public function update(AccessLog $accessLog, array $data): AccessLog;
    public function delete(AccessLog $accessLog): bool;
}
