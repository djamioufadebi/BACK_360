<?php

namespace Modules\AccessManagement\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Modules\AccessManagement\Notifications\AdminPasswordResetRequestNotification;
use Modules\AccessManagement\Repositories\Eloquent\UserRepository;
use Modules\ClientManagement\Repositories\Eloquent\ClientRepository;
use Modules\HRManagement\Repositories\Eloquent\EmployeeRepository;
use Symfony\Component\HttpFoundation\Response;

class UserService
{
    public function __construct(
        protected UserRepository $user_repository,
        protected EmployeeRepository $employee_repository,
        protected ClientRepository $client_repository
    ) {}

    public function getAllUsers(Request $request): AnonymousResourceCollection
    {
        return $this->user_repository->getAllUsers($request);
    }

    /**
     * storeUser
     *
     * @param  mixed  $data
     * @return void
     */
    public function storeUser($data): User
    {

        if ($this->user_repository->existsByEmail($data['email'])) {
            throw new BusinessRuleException('Cette adresse mail est déjà utilisée.', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return DB::transaction(function () use ($data) {
            // Création de l'employé
            $employee = $this->employee_repository->createEmployee($data);

            // Génération et hashage du mot de passe temporaire
            $temp_pwd = generateRandomString();
            $hashed_pwd = Hash::make($temp_pwd);

            // Préparation des données utilisateur
            $user_data = [
                ...$data,
                'password' => $hashed_pwd,
                'temp_pwd' => $temp_pwd,
                'is_true_password' => false,
                'target_id' => $employee->id,
                'target_type' => get_class($employee),
                'email_verified_at' => Carbon::now()
            ];

            // Création de l'utilisateur et attribution du rôle
            $user = $this->user_repository->createUser($user_data);
            $user->syncRoles($data['roles']);

            // Ajout du mot de passe temporaire pour retour
            $user->temp_pwd = $temp_pwd;

            return $user;
        });
    }

    public function getUserByUuid($uuid): User
    {
        $user = $this->user_repository->getUserByUuid($uuid);
        if (! $user) {
            throw new ModelNotFoundException('Utilisateur non trouvé.');
        }

        return $user;
    }

    public function getCurrentUser(): ?User
    {
        // Par exemple, masquer certains champs sensibles, ajouter des rôles/permissions, etc.
        $user = $this->user_repository->getAuthenticatedUser();

        return $user;
    }

    public function updateUser($uuid, $data): User
    {
        // Vérifier si l'utilisateur existe
        $user = $this->getUserByUuid($uuid);

        return $this->user_repository->updateUser($uuid, $data);
    }

    /**
     * deleteUser

     *
     * @param  mixed  $id
     */
    public function deleteUser($user): bool
    {
        if ($user->target) {
            $user->target->delete();
        }
        return $user->delete();
    }

    /**
     * Réinitialiser le mot de passe par l'admin
     *
     * @param  mixed $email
     * @return void
     */
    public function resetUserPassword($email)
    {
        $user = $this->user_repository->getUserByEmail($email);
        // Générer le mot de passe temporaire
        $temp_pwd = generateRandomString();
        // Mettre à jour le mot de passe
        $this->user_repository->updatePassword($user, $temp_pwd);
        // Mettre à jour is_true_password
        $this->user_repository->setIsTruePassword($user, false);

        $user_details = [
            'temp_password' => $temp_pwd,
            'email' => $user->email
        ];

        return $user_details;
    }


    public function defineOwnPassword($uuid, $current_password, $new_password)
    {
        $user = $this->user_repository->getUserByUuid($uuid);

        if (! Hash::check($current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Le mot de passe actuel est incorrect.'],
            ]);
        }

        if (strlen($new_password) < 8) {
            throw ValidationException::withMessages([
                'new_password' => ['Le nouveau mot de passe doit contenir au moins 8 caractères.'],
            ]);
        }

        $this->user_repository->updatePassword($user, $new_password);
        $this->user_repository->setIsTruePassword($user, true);

        return $user;
    }

    public function notifyAdminsOfPasswordResetRequest($user_email)
    {
        $user = $this->user_repository->getUserByEmail($user_email);

        $admins = $this->user_repository->getAllAdmins();
        Log::info($admins);

        // Si des emails d'administrateurs sont configurés
        if (!empty($admins)) {
            // Envoyer la notification à chaque administrateur trouvé
            foreach ($admins as $admin) {
                $admin->notify(new AdminPasswordResetRequestNotification($user));
                
            }
        }
    }
}
