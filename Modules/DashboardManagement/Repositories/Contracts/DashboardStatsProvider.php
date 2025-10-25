<?php

namespace Modules\DashboardManagement\Repositories\Contracts;

use App\Models\User;

interface DashboardStatsProvider
{
    /**
     * Retourne les statistiques spécifiques pour un module,
     * potentiellement filtrées par l'utilisateur connecté.
     *
     * @param \App\Models\User|null $user L'utilisateur connecté, ou null.
     * @return array
     */
    public function getStats(?User $user = null): array;
}