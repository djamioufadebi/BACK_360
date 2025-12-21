<?php

namespace Modules\TaskManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Entities\Section;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
interface TaskRepositoryInterface
{
    public function create(Section $section, array $data): Task;
    public function update(Section $section, Task $task, array $data): Task;
    public function delete(Section $section, Task $task): bool;
    public function findByUuid(Section $section, string $uuid): ?Task;
    public function findById(Section $section, int $id): ?Task;
    public function getAll(Section $section, Request $request): AnonymousResourceCollection;
}