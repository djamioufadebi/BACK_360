<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Entities\TaskTag;
use Modules\TaskManagement\Repositories\Contracts\TaskTagRepositoryInterface;
use Modules\TaskManagement\Transformers\TaskTagResource;

class TaskTagRepository implements TaskTagRepositoryInterface
{
    public function create(array $data): TaskTag
    {
        return TaskTag::create($data);
    }

    public function update(TaskTag $tag, array $data): TaskTag
    {
        $tag->update($data);
        return $tag;
    }

    public function delete(TaskTag $tag): bool
    {
        return $tag->delete();
    }

    public function findByUuid(string $uuid): TaskTag
    {
        $tag = TaskTag::whereUuid($uuid)->first();
        if(!$tag){
           throw new ModelNotFoundException('Tag non trouvée');
        }
        return $tag;
    }

    public function findById(int $id): TaskTag
    {
        $tag = TaskTag::whereId($id)->first();
        if(!$tag){
           throw new ModelNotFoundException('Tag non trouvée');
        }
        return $tag;
    }

    public function getAll(Request $request): AnonymousResourceCollection
    {
        $tag = TaskTag::OrderBy('created_at', 'desc');

        return TaskTagResource::collection($tag);
    }
}