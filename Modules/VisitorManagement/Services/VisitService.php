<?php

namespace Modules\VisitorManagement\Services;

use Illuminate\Http\Request;
use Modules\VisitorManagement\Entities\Visit;
use Modules\VisitorManagement\Repositories\Eloquent\VisitRepository;

class VisitService 
{
    public function __construct(protected VisitRepository $visit_repository) {}

    public function all(Request $request)
    {
        return $this->visit_repository->all($request);
    }

    public function findVisitById(int $id): ?Visit
    {
        return $this->visit_repository->findById($id);
    }

    public function createVisit(array $data): Visit
    {
        return $this->visit_repository->create($data);
    }

    public function updateVisit(Visit $visit, array $data): Visit
    {
        return $this->visit_repository->update($visit, $data);
    }

    public function deleteVisit(Visit $visit): bool
    {
        return $this->visit_repository->delete($visit);
    }
}