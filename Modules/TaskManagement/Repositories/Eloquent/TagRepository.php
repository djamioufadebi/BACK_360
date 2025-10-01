<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\TaskManagement\Entities\Tags;
use Modules\TaskManagement\Transformers\TagResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Contracts\TagRepositoryInterface;

class TagRepository implements TagRepositoryInterface
{
    public function create(array $data): Tags
    {
        return Tags::create($data);
    }

    public function update(Tags $tag, array $data): Tags
    {
        $tag->update($data);
        return $tag;
    }

    public function delete(Tags $tag): bool
    {
        return $tag->delete();
    }

    public function findByUuid(string $uuid): Tags
    {
        $tag = Tags::whereUuid($uuid)->first();
        if(!$tag){
           throw new ModelNotFoundException('Tag non trouvée');
        }
        return $tag;
    }

    public function findById(int $id): Tags
    {
        $tag = Tags::whereId($id)->first();
        if(!$tag){
           throw new ModelNotFoundException('Tag non trouvée');
        }
        return $tag;
    }

    public function getAll(Request $request): AnonymousResourceCollection
    {
        $tag = Tags::OrderBy('created_at', 'desc');

        return TagResource::collection($tag);
    }
}