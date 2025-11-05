<?php

namespace Modules\AccessManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Modules\AccessManagement\Services\AuthService;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\AccessManagement\Http\Requests\Auth\LoginRequest;
use Modules\AccessManagement\Repositories\Eloquent\UserRepository;
use Modules\AccessManagement\Services\AuthActivityLogger;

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
    public function __construct(
        private AuthService $auth_service,
        protected UserRepository $user_repository,
        protected AuthActivityLogger $auth_activity_logger
    ) {}

    /**
     * Authentifier un utilisateur
     *
     * Authentifie un utilisateur et retourne un token d'accès JWT.
     *
     * @bodyParam email string required L'adresse email de l'utilisateur. Exemple: admin@inov360.com
     * @bodyParam password string required Le mot de passe (min. 8 caractères). Exemple: Admin@2025
     * @bodyParam client_id string required L'id du client. Exemple: 1
     * @bodyParam client_secret string required La clé secrète du client. Exemple: secret
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Connexion réussie.",
     *   "data": {
     *     "access_token": "eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9...",
     *     "token_type": "Bearer",
     *     "expires_in": 3600,
     *     "user": {
     *       "email": "admin@inov360.com"
     *     }
     *   }
     * }
     *
     * @response 401 {
     *   "success": false,
     *   "message": "Email et/ou mot de passe incorrects."
     * }
     *
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue lors de la connexion."
     * }
     */
    public function login(LoginRequest $request)
    {
        try {
            $credentials = $request->only('email', 'password');

            if (!$authenticatedUser = $this->auth_service->authenticate($credentials)) {
                Log::warning("Échec de connexion pour {$request->email}");
                return unauthorizedResponse('Email et/ou mot de passe incorrects.');
            }

            $this->auth_service->ensureEmailIsVerified();
            $token = $this->auth_service->generateAccessToken($request);

            $user = $this->user_repository->getUserByUuid($authenticatedUser->uuid)->loadMissing('roles', 'permissions');
            $this->auth_activity_logger->loginSuccess($user, $request, [
                'token_type' => $token['token_type'] ?? null,
                'expires_in' => $token['expires_in'] ?? null,
            ]);
            Log::info('Connexion réussie pour ' . $request->email);

            $data = [
                'message' => 'Connexion réussie.',
                'access_token' => $token['access_token'],
                'refresh_token' => $token['refresh_token'] ?? null,
                'token_type' => 'Bearer',
                'expires_in' => $token['expires_in'],
                'user' => new UserResource($user),
            ];

            return successResponse('Connexion réussie', $data);
        } catch (\Exception $e) {
            Log::error('Erreur de connexion pour ' . $request->email . ': ' . $e->getMessage());
            return serverErrorResponse($e->getMessage(), $e->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    /*public function login(LoginRequest $request)
    {
        try {
            $credentials = $request->only('email', 'password', 'client_id', 'client_secret');

            if (!$authenticated_user = $this->auth_service->authenticate($credentials)) {
                Log::warning("Échec de connexion pour {$request->email}");
                return unauthorizedResponse('Email et/ou mot de passe incorrects.');
            }

            $this->auth_service->ensureEmailIsVerified();
            $token = $this->auth_service->generateAccessToken($request->email, $request->password, $request->client_id, $request->client_secret);

            $user = $this->user_repository->getUserByUuid($authenticated_user->uuid);
            Log::info('Connexion réussie pour ' . $request->email);

            $data = [
                'message' => 'Connexion réussie.',
                'access_token' => $token['access_token'],
                'refresh_token' => $token['refresh_token'] ?? null,
                'token_type' => 'Bearer',
                'expires_in' => $token['expires_in'],
                'user' => new UserResource($user),
            ];

            return successResponse('Connexion réussie', $data);
        } catch (\Throwable $e) {
            Log::error('Erreur de connexion pour ' . $request->email . ': ' . $e->getMessage());
            return serverErrorResponse('Une erreur est survenue lors de la connexion.');
        }
    }*/

    /**
     * Déconnecter un utilisateur
     *
     * Ce point de terminaison permet de déconnecter un utilisateur authentifié en révoquant son token d'accès.
     *
     * ### Prérequis
     * - L'utilisateur doit être authentifié avec un token JWT valide.
     *
     * @authenticated
     * @header Authorization required Token JWT pour l'authentification. Exemple: Bearer eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9...
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Déconnexion réussie."
     * }
     *
     * @response 401 {
     *   "success": false,
     *   "message": "Utilisateur non authentifié."
     * }
     *
     * @response 500 {
     *   "success": false,
     *   "message": "Une erreur est survenue lors de la déconnexion."
     * }
     */
    public function logout(Request $request)
    {
        displayLog('info', 'Tentative de déconnexion pour ' . $request->email);

        try {
            if (Auth::guard('api')->check()) {
                $user = $request->user();

                // Récupère le token AVANT suppression
                $token = $user->currentAccessToken();

                if ($token) {
                    $token->delete();
                }

                Log::info('Token d\'accès révoqué pour ' . $user->email);

                $this->auth_activity_logger->logout($user, $request);

                Log::info('Déconnexion réussie pour ' . $request->email);
                return successResponse('Déconnexion réussie');
            } else {
                return unauthorizedResponse('Cet utilisateur ' . $request->email . ' n\'est pas authentifié.');
            }
        } catch (\Throwable $e) {
            Log::error('Erreur de déconnexion ' . $request->email . ': ' . $e->getMessage());

            return serverErrorResponse(config('constants.general_error_message'));
        }
    }
}
