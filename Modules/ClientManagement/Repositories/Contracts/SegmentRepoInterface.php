<?php

namespace Modules\ClientManagement\Repositories\Contracts;

use Illuminate\Http\Request;
use Modules\ClientManagement\Entities\Segment;

interface SegmentRepoInterface
{
    public function all(Request $request);
    public function findByUuid($uuid): Segment;
    public function create($data): Segment;
    public function update(Segment $segment, $data): Segment;
    public function delete(Segment $segment): bool;
}