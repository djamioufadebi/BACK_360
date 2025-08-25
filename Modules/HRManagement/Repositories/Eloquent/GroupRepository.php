<?php

namespace Modules\HRManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Group;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\HRManagement\Transformers\Group\GroupResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Contracts\GroupRepositoryInterface;

class GroupRepository implements GroupRepositoryInterface
{
    
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Group::with('employees');
        $query->orderByDesc('created_at');

        // Appliquer la recherche personnalisée sur les champs pertinents
        $groups = customMultipleResearch(
            $query,
            $request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page']),
            [
                'name',
                'description',
                'created_at',
                'updated_at'
            ],
            'id'
        );

        return GroupResource::collection($groups);
    }

    public function create($data): Group
    {
        return Group::create($data);
    }

    public function findByUuid($uuid): Group
    {
        $group = Group::where('uuid', $uuid)->first();
        if (!$group) {
            throw new ModelNotFoundException('Groupe non trouvé');
        }
        return $group;
    }

    public function findById($id): Group
    {
        $group = Group::find($id);
        if (!$group) {
            throw new ModelNotFoundException('Groupe non trouvé');
        }
        return $group;
    }

    public function update(Group $group, array $data): Group
    {
        $group->update($data);
        return $group;
    }

    public function delete(Group $group): bool
    {
        return $group->delete();
    }

    public function attachEmployees(Group $group, array $employee_ids): void
    {
        $group->employees()->syncWithoutDetaching($employee_ids);
    }

    public function detachEmployees(Group $group, array $employee_ids): void
    {
        $group->employees()->detach($employee_ids);
    }
}
