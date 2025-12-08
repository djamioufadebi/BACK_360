<?php

namespace Modules\VisitorManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Modules\VisitorManagement\Entities\Visitor;
use Modules\VisitorManagement\Repositories\Contracts\VisitorInterface;
use Modules\VisitorManagement\Repositories\Eloquent\VisitorRepository;

class VisitorService
{
    public function __construct(protected VisitorRepository $visitor_repository) {}

    public function all(Request $request)
    {
        return $this->visitor_repository->all($request);
    }

    public function findVisitorById(int $id): ?Visitor
    {
        return $this->visitor_repository->findById($id);
    }

    public function createVisitor(array $data): Visitor
    {
       
        return $this->visitor_repository->create($data);
    }

    public function createMultipleVisitors(array $data): Collection
    {
        return $this->visitor_repository->createMultiple($data);
    }

    public function updateVisitor(Visitor $visitor, array $data): Visitor
    {
        return $this->visitor_repository->update($visitor, $data);
    }

    public function deleteVisitor(Visitor $visitor): bool
    {
        return $this->visitor_repository->delete($visitor);
    }
}