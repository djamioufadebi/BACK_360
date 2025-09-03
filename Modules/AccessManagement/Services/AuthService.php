<?php

namespace Modules\AccessManagement\Services;

use App\Models\User;
use Laravel\Passport\Client as OauthClient;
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

    public function generateAccessToken(Request $request)
    {
        $email = $request->email;
        $password = $request->password;
        $clientId = $request->client_id;
        $clientSecret = $request->client_secret;
        // Vérifier si l'utilisateur existe
        $user = User::where('email', $email)->first();
        if (! $user) {
            Log::warning("Tentative de connexion échouée : utilisateur non trouvé pour {$email}");
            throw new \Exception('Identifiants invalides.', Response::HTTP_UNAUTHORIZED);
        }

        //dd($clientId, $clientSecret);

        // Vérifier la validité du client
        $oauthClient = OauthClient::where('id', $clientId)->where('secret', $clientSecret)->first();
        if (!$oauthClient) {
            Log::warning("Tentative de connexion échouée : client_id ou client_secret invalide pour {$email}");
            throw new \Exception('Identifiants du client invalides.', Response::HTTP_UNAUTHORIZED);
        }

        //dd($oauthClient);

        $request = Request::create('/oauth/token', 'POST', [
            'grant_type' => 'password',
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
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
