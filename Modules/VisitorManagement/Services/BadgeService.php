<?php

namespace Modules\VisitorManagement\Services;

use Modules\VisitorManagement\Repositories\Eloquent\BadgeRepository;
use Illuminate\Http\Request;
use Modules\VisitorManagement\Entities\Badge;

class BadgeService 
{
    public function __construct(protected BadgeRepository $badge_repository) {}

    public function all(Request $request)
    {
        return $this->badge_repository->all($request);
    }

    public function findById(int $id): ?Badge
    {
        return $this->badge_repository->findById($id);
    }

    public function createBadge(array $data): Badge
    {
        return $this->badge_repository->create($data);
    }

    public function updateBadge(Badge $badge, array $data): Badge
    {
        return $this->badge_repository->update($badge, $data);
    }

    public function deleteBadge(Badge $badge): bool
    {
        return $this->badge_repository->delete($badge);
    }

    public function disableBadge(Badge $badge): Badge
    {
        return $this->badge_repository->disable($badge);
    }
}