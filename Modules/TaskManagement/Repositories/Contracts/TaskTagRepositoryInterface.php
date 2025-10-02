<?php

namespace Modules\TaskManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Entities\TaskTag;

interface TaskTagRepositoryInterface
{
    public function create(array $data): TaskTag;
    public function update(TaskTag $tag, array $data): TaskTag;
    public function delete(TaskTag $tag): bool;
    public function findByUuid(string $uuid): ?TaskTag;
    public function findById(int $id): ?TaskTag;
    public function getAll(Request $request): AnonymousResourceCollection;
}