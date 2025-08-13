<?php

namespace Modules\AccessManagement\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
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

    public function generateAccessToken($email, $password)
    {
        // Vérifier si l'utilisateur existe
        $user = User::where('email', $email)->first();
        if (! $user) {
            Log::warning("Tentative de connexion échouée : utilisateur non trouvé pour {$email}");
            throw new \Exception('Identifiants invalides.', Response::HTTP_UNAUTHORIZED);
        }

        // Mettre l'id de la ligne dans la table oauth_clients
        $client_id = env('PASSPORT_CLIENT_ID');

        $client_secret = env('PASSPORT_CLIENT_SECRET');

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
