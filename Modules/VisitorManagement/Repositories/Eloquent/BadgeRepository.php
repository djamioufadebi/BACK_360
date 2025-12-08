<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Transformers\BadgeResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\VisitorManagement\Repositories\Contracts\BadgeInterface;


class BadgeRepository implements BadgeInterface
{
    use DynamicQueryTrait;
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Badge::with('visit')
            ->orderByDesc( 'created_at');

        $searchable = [
            'badge_code', 'description', 'visit_id', 'issued_at', 'expired_at',
            'status', 'is_active', 'created_by', 'updated_by'
        ];
        $query = $this->applyDynamicSearch($query, $request, $searchable);
        $badges  = $this->applyDynamicPagination($query, $request, $searchable);

        return BadgeResource::collection($badges);
    }

    public function findById(int $id): ?Badge
    {
        return Badge::with('visit', 'creator', 'editor')->find($id);
    }

    public function findByUuid(string $uuid): ?Badge
    {
        return Badge::with('visit', 'creator', 'editor')->where('uuid', $uuid)->first();
    }

    public function create(array $data): Badge
    {
        return Badge::create($data);
    }

    public function update(Badge $badge, array $data): Badge
    {
        $badge->update($data);
        return $badge->load('visit');
    }

    public function delete(Badge $badge): bool
    {
        return $badge->delete();
    }

    public function disable(Badge $badge): Badge
    {
        if ($badge->is_disabled) {
            $this->update($badge, [
                'is_disabled' => false,
                'status' => 'disabled'
            ]);
            
        } else {
            $this->update($badge, [
                'is_disabled' => true,
                'status' => 'enabled'
            ]);
        }
        return $badge;
    }

}