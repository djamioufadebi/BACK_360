<?php

namespace Modules\TaskManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Tags    ;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface TagRepositoryInterface
{
    public function create(array $data): Tags;
    public function update(Tags $tag, array $data): Tags;
    public function delete(Tags $tag): bool;
    public function findByUuid(string $uuid): ?Tags;
    public function findById(int $id): ?Tags;
    public function getAll(Request $request): AnonymousResourceCollection;
}