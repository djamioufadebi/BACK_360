<?php

namespace Modules\VisitorManagement\Repositories\Eloquent;

use Modules\VisitorManagement\Entities\Badge;
use Modules\VisitorManagement\Transformers\BadgeResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\VisitorManagement\Repositories\Contracts\BadgeInterface;
use Illuminate\Http\Request;


class BadgeRepository implements BadgeInterface
{
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = Badge::with('visit')
            ->orderBy($request->input('sort', 'issued_at'), $request->input('order', 'desc'));

        if ($request->has('search')) {
            $query->where('badge_code', 'like', '%' . $request->search . '%');
        }

        return BadgeResource::collection($query->paginate($request->input('per_page', 10)));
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