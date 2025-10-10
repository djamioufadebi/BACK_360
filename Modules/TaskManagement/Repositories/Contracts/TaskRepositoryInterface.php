<?php

namespace Modules\TaskManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Entities\Section;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
interface TaskRepositoryInterface
{
    public function create(array $data, Section $section): Task;
    public function update(Task $task, array $data, Section $section): Task;
    public function delete(Task $task, Section $section): bool;
    public function findByUuid( Section $section, string $uuid): ?Task;
    public function findById( Section $section, int $id): ?Task;
    public function getAll(Request $request, Section $section): AnonymousResourceCollection;
}