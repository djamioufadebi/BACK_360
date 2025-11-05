<?php

namespace Modules\TaskManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Comment;
use Modules\TaskManagement\Entities\Task;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface CommentRepositoryInterface
{
    public function create(Task $task, array $data): Comment;
    public function update(Task $task, Comment $comment, array $data): Comment;
    public function delete(Task $task, Comment $comment): bool;
    public function findByUuid(string $uuid): ?Comment;
    public function findById(int $id): ?Comment;
    public function getAll(Task $task, Request $request): AnonymousResourceCollection;
}