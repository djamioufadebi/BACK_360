<?php

namespace Modules\TaskManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Comment;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface CommentRepositoryInterface
{
    public function create(array $data): Comment;
    public function update(Comment $comment, array $data): Comment;
    public function delete(Comment $comment): bool;
    public function findByUuid(string $uuid): ?Comment;
    public function findById(int $id): ?Comment;
    public function getAll(Request $request): AnonymousResourceCollection;
}