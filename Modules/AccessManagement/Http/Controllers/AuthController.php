<?php

namespace Modules\AccessManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\AccessManagement\Http\Requests\Auth\LoginRequest;
use Modules\AccessManagement\Repositories\Eloquent\UserRepository;
use Modules\AccessManagement\Services\AuthService;
use Modules\AccessManagement\Transformers\UserResource;

/**
 * @group Authentification
 *
 * APIs pour la gestion de l'authentification
 */
class AuthController extends Controller
{
    /**
     * __construct
     *
     * @param  mixed $auth_service
     * @return void
     */
    public function __construct(private AuthService $auth_service, protected UserRepository $user_repository) {}


    /**
     * Authentifier un utilisateur
     *
     * Ce point de terminaison permet d'authentifier un utilisateur
     * 
     * @param  mixed $request
     * @return void
     */
    public function login(LoginRequest $request)
    {

        try {
            // Appel du service pour tenter d'authentifier l'utilisateur
            // En cas de mauvais paramètres de connexion
            if (!$authenticated_user = $this->auth_service->authenticate($request->only('email', 'password'))) {
                Log::info($authenticated_user);
                Log::warning("Échec de connexion pour {$request->email}");
                return unauthorizedResponse('Email et/ou mot de passe incorrects.');
            }
            // Vérifier si l'email est vérifié ou le compte activé
            $this->auth_service->ensureEmailIsVerified();
            // Génération du token d'accès
            $token = $this->auth_service->generateAccessToken(
                $request->client_id,
                $request->client_secret,
                $request->email,
                $request->password
            );

            $user = $this->user_repository->getUserByUuid($authenticated_user->uuid);

            displayLog('info', 'Connexion réussie pour ' . $request->email);
            $data = [
                'message' => 'Connexion réussie.',
                'access_token' => $token['access_token'],
                'refresh_token' => $token['refresh_token'] ?? null,
                'token_type' => $token['token_type'],
                'expires_in' => $token['expires_in'],
                'user' => new UserResource($user)
            ];
          
            return successResponse('Connexion réussie', $data);
        } catch (\Throwable $e) {
            displayLog('error', 'Erreur de connexion pour ' . $request->email);
            return serverErrorResponse(config('constants.general_error_message'));
        }
    }

    /**
     * Déconnecter un utilisateur
     *
     * Ce point de terminaison permet de déconnecter un utilisateur
     *
     * @authenticated
     */
    public function logout(Request $request)
    {
        displayLog('info', 'Tentative de déconnexion pour ' . $request->email);

        try {
            // Vérifie si un utilisateur est authentifié 
            if (Auth::guard('api')->check()) {
                // Récupère l'utilisateur authentifié via Passport
                $user = $request->user();

                // Révoque le token d'accès actuel
                $user->currentAccessToken()->delete();
                successResponse('Déconnexion réussie pour ' . $request->email);
            } else {
                unauthorizedResponse('Cet utilisateur ' . $request->email . 'n\'est pas authentifié.');
            }

            displayLog('info', 'Déconnexion réussie pour ' . $request->email);

            return response()->json(['message' => 'Déconnexion réussie.'])->withoutCookie('access_token');
        } catch (\Throwable $e) {
            displayLog('error', 'Erreur de déconnexion ' . $request->email, $e->getMessage());

            serverErrorResponse(config('constants.general_error_message'));
        }
    }
}
