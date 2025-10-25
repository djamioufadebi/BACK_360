<?php

namespace Modules\AdministrativeManagement\Services;

use App\Models\User;
use Modules\DashboardManagement\Repositories\Contracts\DashboardStatsProvider;

class ServiceNoteStatsProvider implements DashboardStatsProvider
{
    public function getStats(?User $user = null): array
    {
        if (!$user) {
            return [
                'latest_attached_service_notes' => [],
                'total_attached_service_notes' => 0,
            ];
        }

        // Supposons une relation Many-to-Many ou Polymorphic Many-to-Many pour les destinataires
        // Par exemple, si ServiceNote a un morphToMany (ou belongsToMany) vers User.
        // Ou si User a un belongsToMany vers ServiceNote
        $attachedServiceNotes = $user->serviceNotes() // Supposons que User a une relation serviceNotes()
            ->latest('created_at')
            ->limit(5)
            ->get(['uuid', 'subject', 'created_at']);

        // Ou si ServiceNote a une table pivot pour les destinataires (users, employees, departments, etc.)
        // $attachedServiceNotes = ServiceNote::whereHas('recipients', function ($query) use ($user) {
        //     $query->where('recipient_id', $user->id)
        //           ->where('recipient_type', User::class); // Ou Modules\HRManagement\Entities\Employee::class si c'est par employé
        // })->latest('created_at')->limit(5)->get(['uuid', 'subject', 'created_at']);

        $totalAttachedServiceNotes = $user->serviceNotes()->count();

        return [
            'latest_attached_service_notes' => $attachedServiceNotes->toArray(),
            'total_attached_service_notes' => $totalAttachedServiceNotes,
        ];
    }
}
