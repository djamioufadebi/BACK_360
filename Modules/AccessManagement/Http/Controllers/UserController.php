<?php

namespace Modules\AccessManagement\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\AccessManagement\Http\Requests\Auth\ForgotPasswordRequest;
use Modules\AccessManagement\Http\Requests\User\ChangePasswordRequest;
use Modules\AccessManagement\Http\Requests\User\ResetPasswordRequest;
use Modules\AccessManagement\Http\Requests\User\StoreUserRequest;
use Modules\AccessManagement\Http\Requests\User\UpdateUserRequest;
use Modules\AccessManagement\Services\UserService;
use Modules\AccessManagement\Transformers\UserResource;

/**
 * @group Gestion des utilisateurs
 *
 * Ces points de terminaisons permettent de gérer les utilisateurs de l'application.
 */
class UserController extends Controller
{
    public function __construct(protected UserService $user_service) {
    }

    /**
     * Obtenir tous les utilisateurs
     *
     * Récupère la liste de tous les utilisateurs avec leurs rôles et informations associées.
     *
     * @authenticated
     * @queryParam search string Recherche par nom, prénom ou email. Exemple: admin
     * @queryParam per_page int Nombre d'utilisateurs par page. Exemple: 10
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Liste des utilisateurs.",
     *   "data": [
     *     {
     *       "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *       "last_name": "Admin",
     *       "first_name": "System",
     *       "email": "admin@inov360.com"
     *     }
     *   ]
     * }
     */
    public function index(Request $request)
    {
        $users = $this->user_service->getAllUsers($request);

        return successResponse('Liste des utilisateurs.', UserResource::collection($users));

    }

    /**
     * Ajouter un utilisateur
     *
     * Crée un nouvel utilisateur avec un mot de passe temporaire et attribue des rôles.
     *
     * @authenticated
     * @bodyParam last_name string required Le nom de l'utilisateur. Exemple: Admin
     * @bodyParam first_name string required Le prénom de l'utilisateur. Exemple: System
     * @bodyParam phone string required Le numéro de téléphone. Exemple: +1234567890
     * @bodyParam birthday date nullable La date de naissance. Exemple: 1990-01-01
     * @bodyParam email string required L'email de l'utilisateur. Exemple: user@inov360.com
     * @bodyParam roles array required Les rôles à attribuer. Exemple: ["admin", "seller"]
     *
     * @response 201 {
     *   "success": true,
     *   "message": "Utilisateur créé avec succès.",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "last_name": "Admin",
     *     "first_name": "System",
     *     "email": "user@inov360.com",
     *     "temp_pwd": "X7k9pLm2"
     *   }
     * }
     *
     * @response 422 {
     *   "success": false,
     *   "message": "Cette adresse mail est déjà utilisée."
     * }
     */
    public function store(StoreUserRequest $user_request)
    {
        $user = $this->user_service->storeUser($user_request->validated());
        Log::info('Utilisateur créé avec succès');
        return createdResponse('Utilisateur créé avec succès', new UserResource($user));
    }

    /**
     * Obtenir le détail d'un utilisateur
     *
     * Récupère les détails d'un utilisateur spécifique par son UUID.
     *
     * @authenticated
     * @urlParam user string required L'UUID de l'utilisateur. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Utilisateur trouvé.",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "last_name": "Admin",
     *     "first_name": "System",
     *     "email": "admin@inov360.com"
     *   }
     * }
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Utilisateur non trouvé."
     * }
     */
    public function show(User $user)
    {
        $user = $this->user_service->getUserByUuid($user->uuid);
        return successResponse('Utilisateur trouvé.', new UserResource($user));
    }

    /**
     * Obtenir le profil de l'utilisateur connecté
     *
     * Récupère les informations de l'utilisateur actuellement authentifié.
     *
     * @authenticated
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Profil utilisateur.",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "email": "admin@inov360.com"
     *   }
     * }
     *
     * @response 401 {
     *   "success": false,
     *   "message": "Utilisateur non authentifié."
     * }
     */
    public function me()
    {
        $user = $this->user_service->getCurrentUser();

        if (!$user) {
            return unauthorizedResponse('Utilisateur non authentifié');
        }

        return successResponse('Profil utilisateur', $user);
    }

    /**
     * Mettre à jour un utilisateur
     *
     * Met à jour les informations d'un utilisateur existant.
     *
     * @authenticated
     * @urlParam user string required L'UUID de l'utilisateur. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam last_name string nullable Le nouveau nom. Exemple: AdminUpdated
     * @bodyParam first_name string nullable Le nouveau prénom. Exemple: SystemUpdated
     * @bodyParam phone string nullable Le nouveau numéro de téléphone. Exemple: +0987654321
     * @bodyParam email string nullable Le nouvel email. Exemple: admin.updated@inov360.com
     * @bodyParam roles array nullable Les nouveaux rôles. Exemple: ["admin"]
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Utilisateur mis à jour avec succès.",
     *   "data": {
     *     "uuid": "550e8400-e29b-41d4-a716-446655440000",
     *     "last_name": "AdminUpdated",
     *     "first_name": "SystemUpdated",
     *     "email": "admin.updated@inov360.com"
     *   }
     * }
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $user_updated = $this->user_service->updateUser($user->uuid, $request->validated());
        //return roles
        $user_updated->loadMissing('roles');
        return successResponse('Utilisateur mis à jour avec succès.', new UserResource($user_updated));
    }

    /**
     * Supprimer un utilisateur
     *
     * Supprime un utilisateur et ses données associées.
     *
     * @authenticated
     * @urlParam user string required L'UUID de l'utilisateur. Exemple: 550e8400-e29b-41d4-a716-446655440000
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Utilisateur supprimé avec succès."
     * }
     */
    public function destroy(User $user)
    {
        $this->user_service->deleteUser($user);
        return successResponse('Utilisateur supprimé avec succès.');
    }

    /**
     * Demande de réinitialisation du mot de passe
     *
     * Permet à un utilisateur de demander la réinitialisation de son mot de passe.
     *
     * @bodyParam email string required L'email de l'utilisateur. Exemple: user@inov360.com
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Demande de réinitialisation de votre mot de passe envoyée avec succès."
     * }
     */
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $this->user_service->notifyAdminsOfPasswordResetRequest($request->email);
        return successResponse('Demande de réinitialisation de votre mot de passe envoyée avec succès.');
    }

    /**
     * Définir le mot de passe
     *
     * Permet à l'utilisateur de définir son propre mot de passe.
     *
     * @authenticated
     * @bodyParam uuid string required L'UUID de l'utilisateur. Exemple: 550e8400-e29b-41d4-a716-446655440000
     * @bodyParam current_password string required Le mot de passe actuel. Exemple: Admin@2025
     * @bodyParam new_password string required Le nouveau mot de passe (min. 8 caractères). Exemple: NewPass@2025
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Mot de passe mis à jour avec succès."
     * }
     *
     * @response 422 {
     *   "success": false,
     *   "message": "Le mot de passe actuel est incorrect."
     * }
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        $this->user_service->defineOwnPassword(
            $request->uuid,
            $request->input('current_password'),
            $request->input('new_password')
        );
        return successResponse('Mot de passe mis à jour avec succès.');
    }

    /**
     * Réinitialiser le mot de passe d'un utilisateur
     *
     * Permet à un administrateur de réinitialiser le mot de passe d'un utilisateur.
     *
     * @authenticated
     * @bodyParam email string required L'email de l'utilisateur. Exemple: user@inov360.com
     *
     * @response 200 {
     *   "success": true,
     *   "message": "Mot de passe utilisateur réinitialisé avec succès.",
     *   "data": {
     *     "temp_password": "X7k9pLm2",
     *     "email": "user@inov360.com"
     *   }
     * }
     *
     * @response 404 {
     *   "success": false,
     *   "message": "Utilisateur non trouvé."
     * }
     */
    public function resetUserPassword(ResetPasswordRequest $request)
    {
        $result = $this->user_service->resetUserPassword($request->email);

        if (!$result) {
            return notFoundResponse('Utilisateur non trouvé.');
        }
        $data = [
            'temp_password' => $result['temp_password'],
            'email' => $result['email']
        ];
        return successResponse('Mot de passe utilisateur réinitialisé avec succès.', $data);
    }


}
