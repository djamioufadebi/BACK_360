<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Modules\VisitorManagement\Entities\Visitor;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\VisitorManagement\Transformers\Visit\VisitorResource;
use Modules\VisitorManagement\Repositories\Contracts\VisitorInterface;

class VisitorRepository implements VisitorInterface
{
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Visitor::with('visits')
            ->orderBy($request->input('sort', 'created_at'), $request->input('order', 'desc'));

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('full_name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        return VisitorResource::collection($query->paginate($request->input('per_page', 10)));
    }

    public function findById(int $id): ?Visitor
    {
        return Visitor::with(['visits', 'badges', 'creator', 'editor'])->find($id);
    }

    public function findByUuid(string $uuid): ?Visitor
    {
        return Visitor::with(['visits', 'badges', 'creator', 'editor'])->where('uuid', $uuid)->first();
    }

    public function create(array $data): Visitor
    {
        return Visitor::create($data);
    }

    public function update(Visitor $visitor, array $data): Visitor
    {
        $visitor->update($data);
        return $visitor->load('visits');
    }

    public function delete(Visitor $visitor): bool
    {
        return $visitor->delete();
    }
}