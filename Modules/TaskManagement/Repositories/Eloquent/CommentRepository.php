<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Comment;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Transformers\CommentResource;
use Modules\TaskManagement\Transformers\CommentListResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Contracts\CommentRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CommentRepository implements CommentRepositoryInterface
{
    public function create(Task $task, array $data): Comment
    {
        return Comment::create($data);
    }

    public function update(Task $task, Comment $comment, array $data): Comment
    {
        $comment->update($data);
        return $comment;
    }

    public function delete(Task $task, Comment $comment): bool
    {
        return $comment->delete();
    }

    public function findByUuid(string $uuid): Comment
    {
        $comment = Comment::whereUuid($uuid)->first();
        if (!$comment) {
            throw new ModelNotFoundException('Commentaire non trouvé');
        }
        return $comment;
    }

    public function findById(int $id): Comment
    {
        $comment = Comment::whereId($id)->first();
        if (!$comment) {
            throw new ModelNotFoundException('Commentaire non trouvé');
        }
        return $comment;
    }

    public function getAll(Task $task, Request $request): AnonymousResourceCollection
    {
        $perPage   = (int) $request->input('per_page', 20);
        $paginate  = $request->boolean('paginate', true);

        $query = $task->comments()
            ->with(['creator'])
            ->orderByDesc('created_at');

        if ($request->boolean('only_root')) {
            $query->whereNull('parent_id');
        }
        if ($request->filled('parent_uuid')) {
            $parentId = Comment::whereUuid($request->input('parent_uuid'))->value('id');
            if ($parentId) {
                $query->where('parent_id', $parentId);
            }
        }

        $result = $paginate ? $query->paginate($perPage) : $query->get();

        return CommentListResource::collection($result);
    }
}
