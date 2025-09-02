<?php

namespace Modules\VisitorManagement\Repositories\Contracts;

use Modules\VisitorManagement\Entities\Badge;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface BadgeInterface
{
    public function all(Request $request): AnonymousResourceCollection;
    public function findById(int $id): ?Badge;
    public function findByUuid(string $uuid): ?Badge;
    public function create(array $data): Badge;
    public function update(Badge $badge, array $data): Badge;
    public function delete(Badge $badge): bool;
    public function disable(Badge $badge): Badge;
}
