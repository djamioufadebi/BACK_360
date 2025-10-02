<?php

namespace Modules\TaskManagement\Services;

use Illuminate\Http\Request;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Entities\TaskTag;
use Modules\TaskManagement\Repositories\Eloquent\TaskTagRepository;

class TagService 
{
    public function __construct(
        private TaskTagRepository $tags_repository
    ) {}

    public function createTag(array $data): TaskTag
    {
        return $this->tags_repository->create($data);
    }

    public function updateTag(TaskTag $tag, array $data): TaskTag
    {
        return $this->tags_repository->update($tag, $data);
    }

    public function deleteTag(TaskTag $tag): bool
    {
        return $this->tags_repository->delete($tag);
    }

    public function getTagByUuid(string $uuid): TaskTag
    {
        return $this->tags_repository->findByUuid($uuid);
    }

    public function getTagById(int $id): TaskTag
    {
        return $this->tags_repository->findById($id);
    }

    public function getAllTags(Request $request): AnonymousResourceCollection
    {
        return $this->tags_repository->getAll($request);
    }
}