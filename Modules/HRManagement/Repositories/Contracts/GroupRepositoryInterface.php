<?php

namespace Modules\HRManagement\Repositories\Contracts;


use Illuminate\Http\Request;
use Modules\HRManagement\Entities\Group;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface GroupRepositoryInterface
{

    public function getAllGroups(Request $request): AnonymousResourceCollection;
    public function createGroup(array $data): Group;
    public function findGroupById($id): ?Group;
    public function findGroupByUuid($uuid): ?Group;
    public function updateGroup($id, array $data): ?Group;
    public function deleteGroup($id): bool;

}
