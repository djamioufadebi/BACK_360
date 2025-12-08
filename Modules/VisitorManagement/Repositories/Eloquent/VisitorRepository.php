<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use App\Exceptions\BusinessRuleException;
use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Illuminate\Database\Eloquent\Collection;
use Modules\VisitorManagement\Entities\Visitor;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\VisitorManagement\Transformers\Visit\VisitorResource;
use Modules\VisitorManagement\Repositories\Contracts\VisitorInterface;

class VisitorRepository implements VisitorInterface
{
    use DynamicQueryTrait;

    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Visitor::with('visits')
            ->orderByDesc('created_at');
        $searchable = [
            'full_name',
            'email',
            'phone',
            'organization',
            'status',
            'identity_doc_type',
            'identity_number',
            'is_active',
            'created_at',
            'updated_at',
            'created_by',
            'updated_by',
        ];

        $query = $this->applyDynamicSearch($query, $request, $searchable);
        $visitors  = $this->applyDynamicPagination($query, $request, $searchable);

        return VisitorResource::collection($visitors);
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

    public function createMultiple(array $data): Collection
    {
        $visitorsData = $data['visitors'] ?? [];

        $createdVisitors = new Collection();

        foreach ($visitorsData as $visitorData) {
            $visitor = Visitor::create($visitorData);
            $createdVisitors->push($visitor);
        }

        return $createdVisitors;
    }


    public function update(Visitor $visitor, array $data): Visitor
    {
        $visitor->update($data);
        return $visitor->load('visits');
    }

    public function delete(Visitor $visitor): bool
    {
        //verifier si le visiteur a des visites
        if ($visitor->visits()->count() > 0) {
            throw new BusinessRuleException('Le visiteur a des visites');
        }

        return $visitor->delete();
    }
}
