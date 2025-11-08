<?php

namespace Modules\AbsenceManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\AbsenceManagement\Entities\AbsenceType;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AbsenceManagement\Transformers\AbsenceTypeResource;
use Modules\AbsenceManagement\Repositories\Contracts\AbsenceTypeInterface;

class AbsenceTypeRepository implements AbsenceTypeInterface
{
    public function all(Request $request): AnonymousResourceCollection
    {
        $rows = AbsenceType::query()
            ->when($request->filled('active'), fn($q)=>$q->where('is_active', (bool)$request->boolean('active')))
            ->orderBy('name')
            ->paginate($request->integer('per_page',50));

        return AbsenceTypeResource::collection($rows);
    }

    public function findByUuid(string $uuid): AbsenceType
    {
        $type = AbsenceType::where('uuid',$uuid)->first();
       if (!$type) {
           throw new ModelNotFoundException("Type d'absence non trouvé");
       }
        return $type->fresh(['absences']);
    }

    public function findById(int $id): AbsenceType
    {
        $type = AbsenceType::where('id',$id)->first();
       if (!$type) {
           throw new ModelNotFoundException("Type d'absence non trouvé");
       }
        return $type->fresh(['absences']);
    }

    public function create(array $data): AbsenceType
    {
        return AbsenceType::create($data)->refresh();
    }

    public function update(AbsenceType $type, array $data): AbsenceType
    {
        $type->update($data);
        return $type->refresh();
    }

    public function delete(AbsenceType $type): bool
    {
        $type->absences()->delete();
        return (bool) $type->delete();
    }
}