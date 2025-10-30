<?php

use Illuminate\Support\Facades\Broadcast;
use Modules\AdministrativeManagement\Entities\Discussion;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('discussions.{uuid}', function ($user, string $uuid) {
    // Admins: accès total
    $user->loadMissing('roles');
    if ($user->hasAnyRole(['admin','super_admin'])) {
        return [
            'id'    => $user->id,
            'name'  => $user->first_name . ' ' . $user->last_name,
            'avatar'=> $user->avatar ?? null,
        ];
    }

    // Sinon: doit être participant (employee lié à user->target)
    $employeeId = $user->target?->id;
    if (!$employeeId) {
        return false;
    }

    $isParticipant = Discussion::where('uuid',$uuid)
        ->whereHas('employees', fn($q) => $q->where('employees.id',$employeeId))
        ->exists();

    return $isParticipant ? [
        'id'    => $user->id,
        'name'  => $user->first_name . ' ' . $user->last_name,
        'avatar'=> $user->avatar ?? null,
    ] : false;
});
