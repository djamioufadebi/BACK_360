<?php

namespace Modules\TaskManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Entities\TaskPlanning;

interface TaskPlanningInterface
{
    public function all(Request $request) : AnonymousResourceCollection;
    public function findByUuid(string $uuid): ?TaskPlanning;
    public function findById(int $id): ?TaskPlanning;
    public function create(array $data): TaskPlanning;
    public function update(TaskPlanning $planning, array $data): TaskPlanning;
    public function delete(TaskPlanning $planning): bool;
}