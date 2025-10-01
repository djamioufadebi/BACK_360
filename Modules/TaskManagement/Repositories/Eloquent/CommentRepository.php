<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Comment;
use Modules\TaskManagement\Transformers\CommentResource;
use Modules\TaskManagement\Transformers\CommentListResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Contracts\CommentRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CommentRepository implements CommentRepositoryInterface
{
    public function create(array $data): Comment
    {
        return Comment::create($data);
    }

    public function update(Comment $comment, array $data): Comment
    {
        $comment->update($data);
        return $comment;
    }

    public function delete(Comment $comment): bool
    {
        return $comment->delete();
    }

    public function findByUuid(string $uuid): Comment
    {
        $comment = Comment::whereUuid($uuid)->first();
        if(!$comment){
           throw new ModelNotFoundException('Commentaire non trouvé');
        }
        return $comment;
    }

    public function findById(int $id): Comment
    {
        $comment = Comment::whereId($id)->first();
        if(!$comment){
           throw new ModelNotFoundException('Commentaire non trouvé');
        }
        return $comment;
    }

    public function getAll(Request $request): AnonymousResourceCollection
    {
        $comment = Comment::OrderBy('created_at', 'desc');

        return CommentListResource::collection($comment);
    }
}