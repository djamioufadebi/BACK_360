<?php

namespace Modules\HRManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\HRManagement\Entities\Group;
use Modules\HRManagement\Transformers\Group\GroupResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\HRManagement\Repositories\Contracts\GroupRepositoryInterface;

class GroupRepository implements GroupRepositoryInterface
{
    public function getAllGroups(Request $request): AnonymousResourceCollection
    {
        $query = Group::with('employees');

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

        if ($groups->isEmpty()) {
            Log::warning('Aucune donnée de groupe trouvée avec les filtres appliqués: ' . json_encode($request->only(['q', 'filter_by_id', 'sort_by', 'sort_order', 'per_page'])));
        }

        return GroupResource::collection($groups);
    }


    public function createGroup(array $data): Group
    {
        $group = Group::create($data);
        //chargé les données de l'employé
        $group->load('employees');
        return $group;
    }

    public function findGroupByUuid($uuid): ?Group
    {
        //chargé les données de l'employé
        $group = Group::where('uuid', $uuid)->first();
        $group->load('employees');
        return $group;
    }

    public function findGroupById($id): ?Group
    {
        //chargé les données de l'employé
        $group = Group::find($id);
        $group->load('employees');
        return $group;
    }

    public function updateGroup($id, array $data): ?Group
    {
        $group = $this->findGroupById($id);
        $group->update($data);
        //chargé les données de l'employé
        $group->load('employees');
        return $group;
    }

    public function deleteGroup($id): bool
    {
        $group = $this->findGroupById($id);
        $group->employees()->detach();
        return $group ? $group->delete() : false;
    }
}
