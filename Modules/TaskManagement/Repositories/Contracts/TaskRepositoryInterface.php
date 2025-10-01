<?php

namespace Modules\TaskManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
interface TaskRepositoryInterface
{
    public function create(array $data): Task;
    public function update(Task $task, array $data): Task;
    public function delete(Task $task): bool;
    public function findByUuid(string $uuid): ?Task;
    public function findById(int $id): ?Task;
    public function getAll(Request $request): AnonymousResourceCollection;
}