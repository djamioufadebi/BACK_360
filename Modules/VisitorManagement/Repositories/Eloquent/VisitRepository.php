<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\VisitorManagement\Entities\Visit;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\VisitorManagement\Transformers\Visit\VisitResource;
use Modules\VisitorManagement\Repositories\Contracts\VisitInterface;

class VisitRepository implements VisitInterface
{
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Visit::with(['visitor', 'employeeVisited', 'badge'])
            ->orderBy($request->input('sort', 'checkin_time'), $request->input('order', 'desc'));

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('purpose', 'like', '%' . $request->search . '%')
                  ->orWhereHas('visitor', function ($q) use ($request) {
                      $q->where('full_name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        return VisitResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function findById(int $id): ?Visit
    {
        return Visit::with(['visitor', 'employeeVisited', 'badge'])->find($id);
    }

    public function findByUuid(string $uuid): ?Visit
    {
        return Visit::with(['visitor', 'employeeVisited', 'badge'])->where('uuid', $uuid)->first();
    }

    public function create(array $data): Visit
    {
        return Visit::create($data);
    }

    public function update(Visit $visit, array $data): Visit
    {
        $visit->update($data);
        return $visit->load(['visitor', 'employeeVisited', 'badge']);
    }

    public function delete(Visit $visit): bool
    {
        return $visit->delete();
    }

    public function checkIn(Visit $visit): Visit
    {
        $visit->update(['status' => 'checked_in']);
        return $visit->load(['visitor', 'employeeVisited', 'badge']);
    }

    public function checkOut(Visit $visit): Visit
    {
        $visit->update(['status' => 'checked_out']);
        return $visit->load(['visitor', 'employeeVisited', 'badge']);
    }
}