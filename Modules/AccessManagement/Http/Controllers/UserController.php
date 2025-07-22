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
    public function __construct(protected UserService $user_service) {}

    /**
     * Obtenir tous les utilisateurs
     *
     * Ce point de terminaison permet d'accéder à la liste des utilisateurs.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $users = $this->user_service->getAllUsers($request);
        return successResponse('Liste des utilisateurs.', UserResource::collection($users));
    }

    /**
     * Ajouter un utilisateur
     *
     * Ce point de terminaison permet d'ajouter un utilisateur.
     *
     * @authenticated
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
     * Ce point de terminaison permet d'avoir le détail d'un utilisateur.
     *
     * @authenticated
     */
    public function show(User $user)
    {
        $user = $this->user_service->getUserByUuid($user->uuid);
        return successResponse('Utilisateur trouvé.', new UserResource($user));
    }

    /**
     * Obtenir le profil de l'utilisateur connecté
     *
     * Ce point de terminaison permet d'avoir les informations de l'utilisateur connecté.
     *
     * @authenticated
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
     * Obtenir la mise à jour d'un utilisateur
     *
     * Ce point de terminaison permet de mettre à jour les informations d'un utilisateur.
     *
     * @authenticated
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $user_updated = $this->user_service->updateUser($user->uuid, $request->validated());
        return successResponse('Utilisateur mis à jour avec succès.', new UserResource($user_updated));
    }

    /**
     * Obtenir la suppression d'un rôle
     *
     * Ce point de terminaison permet de supprimer un utilisateur.
     *
     * @authenticated
     */
    public function destroy(User $user)
    {
        $this->user_service->deleteUser($user);
        return successResponse('Utilisateur supprimé avec succès.');
    }

    /**
     * Demande de réinitialisation du mot de passe 
     *
     * Ce point de terminaison permet à l'utilisateur de faire une demande de réinitialisation de son mot de passe
     */
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $this->user_service->notifyAdminsOfPasswordResetRequest($request->email);
        return successResponse('Demande de réinitialisation de votre mot de passe envoyée avec succès.');
    }

    /**
     * Définition du mot de passe 
     *
     * Ce point de terminaison permet à l'utilisateur de définir son mot de passe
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
     * Réinitialisation du mot de passe
     *
     * Ce point de terminaison permet à l'administrateur de réinitialiser le mot de passe d'un utilisateur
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
