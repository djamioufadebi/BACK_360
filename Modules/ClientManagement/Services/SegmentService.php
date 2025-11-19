<?php

namespace Modules\ClientManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ClientManagement\Entities\Segment;
use Modules\ClientManagement\Repositories\Eloquent\SegmentRepository;

class SegmentService
{
    public function __construct(protected SegmentRepository $segment_repository) {}

    public function getAllSegments(Request $request)
    {
        return $this->segment_repository->all($request);
    }

    public function findSegmentByUuid($uuid): Segment
    {
        return $this->segment_repository->findByUuid($uuid);
    }

    public function createSegment($data): Segment
    {
        $data['clients_concerned'] = $data['clients'];
        return $this->segment_repository->create($data);
    }

    public function updateSegment(Segment $segment, $data): Segment
    {
        return DB::transaction(function () use ($segment, $data) {
            $data['clients_concerned'] = $data['clients'];
            $segment = $this->segment_repository->update($segment, $data);
            return $segment;
        });
    }

    public function deleteSegment(Segment $segment): bool
    {
        return $this->segment_repository->delete($segment);
    }

    public function changeStatus(Segment $segment): Segment
    {
        if ($segment->status === false) {
            $segment->update([
                'status' => true
            ]);
        } else {
            $segment->update([
                'status' => false
            ]);
        }
        return $segment->refresh();
    }
}
