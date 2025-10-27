<?php

namespace Modules\DashboardManagement\Repositories\Contracts;

use App\Models\User;

interface DashboardStatsProviderInterface
{
    public function key(): string;

    public function supports(User $user): bool;

    public function stats(User $user, array $options = []): array;
}