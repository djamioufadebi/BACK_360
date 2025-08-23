<?php

namespace Modules\HRManagement\Repositories\Contracts;


use Illuminate\Http\Request;
use Modules\HRManagement\Entities\Group;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface GroupRepositoryInterface
{

    public function create(array $data): Group;
    public function all(Request $request): AnonymousResourceCollection;
    public function findByUuid($uuid): Group;
    public function findById($id): Group;
    public function update(Group $group, array $data): Group;
    public function delete(Group $group): bool;
}
