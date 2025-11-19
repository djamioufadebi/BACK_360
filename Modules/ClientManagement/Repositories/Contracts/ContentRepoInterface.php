<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\ClientManagement\Entities\Content;

interface ContentRepoInterface
{
    public function getAll(Request $request);

    public function create($data): Content;

    public function findByUUid($uuid): Content;

    public function findById($id): Content;

    public function update(Content $content, $data): Content;

    public function delete(Content $content): bool;
}