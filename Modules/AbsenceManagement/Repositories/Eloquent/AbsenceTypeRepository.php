<?php

namespace Modules\AbsenceManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\AbsenceManagement\Entities\AbsenceType;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AbsenceManagement\Transformers\AbsenceTypeResource;
use Modules\AbsenceManagement\Repositories\Contracts\AbsenceTypeInterface;

class AbsenceTypeRepository implements AbsenceTypeInterface
{
    use DynamicQueryTrait;
    
    public function all(Request $request): AnonymousResourceCollection
    {
        $absenceTypes = AbsenceType::query()
            ->when($request->filled('active'), fn($q)=>$q->where('is_active', (bool)$request->boolean('active')))
            ->orderBy('name')
            ->paginate($request->integer('per_page',50));

        return AbsenceTypeResource::collection($absenceTypes);
    }

    public function findByUuid(string $uuid): AbsenceType
    {
        $type = AbsenceType::with(['absences', 'creator', 'editor'])->where('uuid',$uuid)->first();
       if (!$type) {
           throw new ModelNotFoundException("Type d'absence non trouvé");
       }
        return $type->fresh(['absences', 'creator', 'editor']);
    }

    public function findById(int $id): AbsenceType
    {
        $type = AbsenceType::with(['absences',  'creator', 'editor'])->where('id',$id)->first();
       if (!$type) {
           throw new ModelNotFoundException("Type d'absence non trouvé");
       }
        return $type->fresh(['absences', 'creator', 'editor']);
    }

    public function create(array $data): AbsenceType
    {
        $data['exclude_weekends'] = true;
        $data['exclude_holidays'] = true;
        return AbsenceType::create($data)->refresh();
    }

    public function update(AbsenceType $type, array $data): AbsenceType
    {
        $data['exclude_weekends'] = true;
        $data['exclude_holidays'] = true;
        $type->update($data);
        return $type->refresh();
    }

    public function delete(AbsenceType $type): bool
    {
        $type->absences()->delete();
        return (bool) $type->delete();
    }
}