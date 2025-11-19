<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\ClientManagement\Entities\Banner;

interface BannerRepoInterface
{
    public function getAll(Request $request);

    public function getEmployeeBanners(Request $request): AnonymousResourceCollection;

    public function create($data): Banner;

    public function findByUUid($uuid): Banner;

    public function findById($id): Banner;

    public function update(Banner $banner, $data): Banner;

    public function delete(Banner $banner): bool;
}