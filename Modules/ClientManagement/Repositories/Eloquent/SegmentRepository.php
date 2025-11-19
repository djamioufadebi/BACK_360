<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use App\Traits\DynamicFilterable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Modules\ClientManagement\Entities\Segment;

class SegmentRepository
{
    use DynamicFilterable;

    public function all(Request $request)
    {
        $query = Segment::with(['creator', 'editor'])->orderBy('created_at', 'desc');

        $filter_config = [
            'filter_text' => [
                'champs' => ['title', 'description'],
            ],
            'filter_equals' => [
                'champs' => ['status'],
            ],
            'filter_date_interval' => [
                ['champ' => 'created_at', 'start' => 'start_date', 'end' => 'end_date'],
            ],
        ];

        return $this->applyFiltersAndPaginate(
            $request,
            $query,
            $filter_config
        );
    }

    public function findByUuid($uuid): Segment
    {
        $segment = Segment::where('uuid', $uuid)->first();
        if (!$segment) {
            throw new ModelNotFoundException('Segment non trouvé');
        }
        return $segment;
    }


    public function create($data): Segment
    {
        return Segment::create($data);
    }

    public function update(Segment $segment, $data): Segment
    {
        $segment->update($data);
        return $segment;
    }

    public function delete(Segment $segment): bool
    {
        return $segment->delete();
    }
}
