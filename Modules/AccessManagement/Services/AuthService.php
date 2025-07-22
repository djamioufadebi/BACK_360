<?php

namespace Modules\AccessManagement\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AuthService
{
    public function authenticate($credentials)
    {
        if (Auth::attempt($credentials)) {
            return Auth::user(); 
        }
        return false;
    }

    public function ensureEmailIsVerified(): void
    {
        $user = Auth::user();
        if (! $user->hasVerifiedEmail()) {
            Auth::logout();
            Log::warning("Connexion refusée : email non vérifié pour {$user->email}");
            throw new \Exception('Votre compte n\'est pas activé.', Response::HTTP_UNAUTHORIZED);
        }
    }

    public function generateAccessToken($client_id, $client_secret, $email, $password)
    {
        // Mettre l'id de la ligne dans la table oauth_clients
        $client_id = null;
        // Le secret key ici pour le moment
        $client_secret = "";
        
        $request = Request::create('/oauth/token', 'POST', [
            'grant_type' => 'password',
            'client_id' => $client_id,
            'client_secret' => $client_secret,
            'username' => $email,
            'password' => $password,
            'scope' => '',
        ]);

        $response = app()->handle($request);

        $status = $response->getStatusCode();

        if ($status !== 200) {
            serverErrorResponse('Erreur lors de la génération du token.');
        }

        return json_decode($response->getContent(), true);
    }
}
