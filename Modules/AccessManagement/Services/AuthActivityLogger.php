<?php

namespace Modules\AccessManagement\Services;

use Illuminate\Http\Request;
use function activity;

class AuthActivityLogger
{
    public function loginSuccess($user, Request $request, array $extra = []): void
    {
        activity('auth')
            ->causedBy($user)           // qui
            ->performedOn($user)        // sur quel "subject" (User lui-même)
            ->event('login')            // type d’événement
            ->withProperties(array_merge([
                'ip'         => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'email'      => $user->email,
                'guard'      => 'api',
            ], $extra))
            ->log('User logged in');
    }

    public function loginFailed(?string $email, Request $request, array $extra = []): void
    {
        activity('auth')
            ->event('login_failed')
            ->withProperties(array_merge([
                'ip'         => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'email'      => $email,
            ], $extra))
            ->log('User login failed');
    }

    public function loginBlockedUnverified($user, Request $request): void
    {
        activity('auth')
            ->causedBy($user)
            ->performedOn($user)
            ->event('login_blocked_unverified')
            ->withProperties([
                'ip'         => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'email'      => $user->email,
            ])
            ->log('Login blocked: email not verified');
    }

    public function logout($user, Request $request): void
    {
        activity('auth')
            ->causedBy($user)   
            ->performedOn($user) 
            ->event('logout')
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => (string) $request->userAgent(),
                'email' => $user->email,
                'token_id' => optional($user->currentAccessToken())->id, 
            ])
            ->log('User logged out');
    }
}
