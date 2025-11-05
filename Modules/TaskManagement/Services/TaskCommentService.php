<?php

namespace Modules\TaskManagement\Services;

use App\Exceptions\BusinessRuleException;
use Modules\TaskManagement\Entities\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Repositories\Eloquent\CommentRepository;

class TaskCommentService
{

    public function __construct(
        private CommentRepository $commentRepository
    ) {}

    public function createComment(Task $task, array $data): Comment
    {
        $comment = $task->comments()->create($data);
        
        return $comment;
    }
    

    public function updateComment(Task $task, Comment $comment, array $data): Comment
    {
        if ($comment->commentable_id !== $task->id) {
            throw new BusinessRuleException('Ce commentaire n\'appartient pas à la tâche spécifiée.');
       }
        $comment = $this->commentRepository->update($task, $comment, $data);
        return $comment;
    }

    public function deleteComment(Task $task, Comment $comment): bool
    {
        if ($comment->commentable_id !== $task->id) {
            throw new BusinessRuleException('Ce commentaire n\'appartient pas à la tâche spécifiée.');
        }
        return $this->commentRepository->delete($task, $comment);
    }

    public function getCommentByUuid(string $uuid): Comment
    {
        return $this->commentRepository->findByUuid($uuid);
    }

    public function getCommentById(int $id): Comment
    {
        return $this->commentRepository->findById($id);
    }

    public function getAllComments(Task $task, Request $request): AnonymousResourceCollection
    {
        return $this->commentRepository->getAll($task, $request);
    }
}
