<?php

namespace Modules\AbsenceManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\Auth;
use Modules\AbsenceManagement\Entities\Absence;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AbsenceManagement\Transformers\AbsenceListResource;
use Modules\AbsenceManagement\Repositories\Contracts\AbsenceInterface;

class AbsenceRepository implements AbsenceInterface
{
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Absence::with(['employee','type','attachments','manager','hr'])
            ->orderByDesc('created_at');

        $searchable = ['status','start_date','end_date','reason','destination'];
        $query = $this->applyDynamicSearch($query,$request,$searchable);
        $rows  = $this->applyDynamicPagination($query,$request,$searchable);

        return AbsenceListResource::collection($rows);
    }


    public function my(Request $request): AnonymousResourceCollection
    {
        $empId = Auth::user()?->target?->id;
        $rows = Absence::with(['type','attachments'])
            ->where('employee_id',$empId)
            ->orderByDesc('start_date')
            ->paginate($request->integer('per_page',15));

        return AbsenceListResource::collection($rows);
    }


    public function team(Request $request): AnonymousResourceCollection
    {
        // Hypothèse : manager voit les absences de son équipe (à adapter à ta logique d’équipe)
        $empId = Auth::user()?->target?->id;
        $rows = Absence::with(['employee','type'])
            ->whereHas('employee.department', fn($q)=>$q->where('responsible_id',$empId))
            ->orderByDesc('start_date')
            ->paginate($request->integer('per_page',15));

        return AbsenceListResource::collection($rows);
    }

    public function findByUuid(string $uuid): Absence
    {
        return Absence::with(['employee','type','attachments','manager','hr'])->where('uuid',$uuid)->firstOrFail();
    }


    public function findById(int $id): ?Absence
    {
        return Absence::with(['employee','type','attachments'])->find($id);
    }


    public function create(array $data): Absence
    {
        $absence = Absence::create($data);
        if (!empty($data['attachments'])) {
            foreach ($data['attachments'] as $att) {
                $absence->addAttachment($att);
            }
        }
        return $absence->fresh(['employee','type','attachments']);
    }


    public function update(Absence $absence, array $data): Absence
    {
        $absence->update($data);
        if (array_key_exists('attachments',$data)) {
            foreach ($data['attachments'] ?? [] as $att) {
                $absence->addAttachment($att);
            }
        }
        return $absence->fresh(['employee','type','attachments']);
    }


    public function delete(Absence $absence): bool
    {
        $absence->attachments()->each(fn($a)=>$a->safeDeleteDocument());
        return (bool) $absence->delete();
    }
}