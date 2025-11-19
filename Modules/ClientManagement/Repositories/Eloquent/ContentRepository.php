<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\ClientManagement\Entities\Content;
use Modules\ClientManagement\Repositories\Contracts\ContentRepoInterface;

class ContentRepository implements ContentRepoInterface
{
    public function getAll(Request $request)
    {
        return Content::all();
    }

    public function create($data): Content
    {
        return Content::create($data);
    }

    public function findByUUid($uuid): Content
    {
        return Content::where('uuid', $uuid)->first();
    }

    public function findById($id): Content
    {
        return Content::where('id', $id)->first();
    }

    public function update(Content $content, $data): Content
    {
        $content->update($data);
        return $content;
    }

    public function delete(Content $content): bool
    {
        return $content->delete();
    }
}