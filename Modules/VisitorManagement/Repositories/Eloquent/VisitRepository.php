<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Support\Facades\File;
use Modules\VisitorManagement\Entities\Visit;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\VisitorManagement\Transformers\Visit\VisitResource;
use Modules\VisitorManagement\Repositories\Contracts\VisitInterface;

class VisitRepository implements VisitInterface
{
    use DynamicQueryTrait;
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Visit::with(['employeeVisited'])
            ->orderByDesc('checkin_time');

        $searchable = [
            'purpose', 
            'notes',
            'status', 
            'checkin_time', 
            'checkout_time', 
            'visitor_id', 
            'employee_visited_id', 
            'badge_id', 
            'created_at', 
            'updated_at', 
            'created_by', 
            'updated_by'
        ];
        $query = $this->applyDynamicSearch($query, $request, $searchable);
        $visits  = $this->applyDynamicPagination($query, $request, $searchable);

        return VisitResource::collection($visits);
    }

    public function findById(int $id): ?Visit
    {
        return Visit::with(['visitors', 'employeeVisited', 'badge', 'creator', 'editor'])->find($id);
    }

    public function findByUuid(string $uuid): ?Visit
    {
        return Visit::with(['visitors', 'employeeVisited', 'badge', 'creator', 'editor'])->where('uuid', $uuid)->first();
    }

    public function create(array $data): Visit
    {
        $visit = Visit::create($data);
        return $visit->load(['visitors', 'employeeVisited', 'badge']);
    }

    public function update(Visit $visit, array $data): Visit
    {
        $visit->update($data);
        return $visit->load(['visitors', 'employeeVisited', 'badge']);
    }

    public function delete(Visit $visit): bool
    {
        return $visit->delete();
    }

    public function checkIn(Visit $visit): Visit
    {
        $visit->update(['status' => 'checked_in']);
        return $visit->load(['visitors', 'employeeVisited', 'badge']);
    }

    public function checkOut(Visit $visit): Visit
    {
        $visit->update(['status' => 'checked_out']);
        return $visit->load(['visitors', 'employeeVisited', 'badge']);
    }

    public function export(Request $request): string
    {
        $query = Visit::with(['visitors', 'employeeVisited', 'badge'])
            ->orderBy($request->input('sort', 'checkin_time'), $request->input('order', 'desc'));

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('purpose', 'like', '%' . $request->search . '%')
                  ->orWhereHas('visitor', function ($q) use ($request) {
                      $q->where('full_name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $visits = $query->get();

        $exportDir = storage_path('app/exports');
        if (!File::exists($exportDir)) {
            File::makeDirectory($exportDir, 0755, true);
        }

        $filePath = $exportDir . '/visits_' . now()->format('Ymd_His') . '.csv';

        $handle = fopen($filePath, 'w');
        // CSV header
        fputcsv($handle, [
            'ID',
            'Visitor',
            'Employee Visited',
            'Purpose',
            'Status',
            'Check-in Time',
            'Check-out Time',
            'Badge Code',
        ]);

        foreach ($visits as $visit) {
            fputcsv($handle, [
                $visit->id,
                $visit->visitors?->full_name ?? '',
                $visit->employeeVisited?->full_name ?? '',
                $visit->purpose,
                $visit->status,
                $visit->checkin_time,
                $visit->checkout_time,
                $visit->badge?->badge_code ?? '',
            ]);
        }

        fclose($handle);

        return $filePath;
    }
}