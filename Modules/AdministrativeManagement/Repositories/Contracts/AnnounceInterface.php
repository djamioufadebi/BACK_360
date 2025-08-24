<?php

namespace Modules\AdministrativeManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\AdministrativeManagement\Entities\Announce;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface AnnounceInterface
{
    public function create(array $data): Announce;
    public function all(Request $request): AnonymousResourceCollection;
    public function findByUuid($uuid): Announce;
    public function findById($id): Announce;
    public function update(Announce $announce, array $data): Announce;
    public function delete(Announce $announce): bool;
}
