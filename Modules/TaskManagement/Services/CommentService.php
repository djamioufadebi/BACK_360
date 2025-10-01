<?php

namespace Modules\TaskManagement\Services;

use Modules\TaskManagement\Repositories\Contracts\CommentRepositoryInterface;
use Modules\TaskManagement\Entities\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommentService 
{

    public function __construct(
        private CommentRepositoryInterface $commentRepository
    ) {}
    public function createComment(array $data): Comment
    {
        return $this->commentRepository->create($data);
    }

    public function updateComment(Comment $comment, array $data): Comment
    {
        return $this->commentRepository->update($comment, $data);
    }

    public function deleteComment(Comment $comment): bool
    {
        return $this->commentRepository->delete($comment);
    }

    public function getCommentByUuid(string $uuid): Comment
    {
        return $this->commentRepository->findByUuid($uuid);
    }

    public function getCommentById(int $id): Comment
    {
        return $this->commentRepository->findById($id);
    }

    public function getAllComments(Request $request): AnonymousResourceCollection
    {
        return $this->commentRepository->getAll($request);
    }
}