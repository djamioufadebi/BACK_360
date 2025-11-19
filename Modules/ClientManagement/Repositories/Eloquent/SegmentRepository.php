<?php

namespace Modules\ClientManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\ClientManagement\Entities\Segment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\ClientManagement\Transformers\SegmentResource;

class SegmentRepository
{
    use DynamicQueryTrait;

    public function all(Request $request)
    {
        $query = Segment::with(['creator', 'editor'])->orderBy('created_at', 'desc');
        

        $searchable = [
            'title',
            'description',
            'status',
            'created_at',
            'start_date',
            'end_date'
        ];

        $query = $this->applyDynamicSearch($query, $request, $searchable);
        $segments  = $this->applyDynamicPagination($query, $request, $searchable);

        return SegmentResource::collection($segments);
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
