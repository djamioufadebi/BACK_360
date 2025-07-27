<?php

namespace Modules\AccessManagement\Services;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Exceptions\BusinessRuleException;
use Illuminate\Database\Eloquent\Collection;
use Modules\HRManagement\Entities\Department;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AccessManagement\Repositories\Eloquent\UserRepository;
use Modules\HRManagement\Repositories\Eloquent\EmployeeRepository;
use Modules\ClientManagement\Repositories\Eloquent\ClientRepository;
use Modules\AccessManagement\Notifications\AdminPasswordResetRequestNotification;

class UserService
{
    public function __construct(
        protected UserRepository $user_repository,
        protected EmployeeRepository $employee_repository,
        //protected ClientRepository $client_repository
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


            // Préparer les données pour l'employé
            $employeeData = [
                'department_id' => $data['department_id'],
                'matricule' => $data['matricule'],
                'cnss_number' => $data['cnss_number'],
                'last_name' => $data['last_name'],
                'first_name' => $data['first_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'ifu' => $data['ifu'],
                'marital_status' => $data['marital_status'],
                'sex' => $data['sex'],
                'address' => $data['address'],
                'seniority' => $data['seniority'],
                'picture_path' => $data['picture_path'] ?? '',
                'nationality' => $data['nationality'],
                'contact_person' => $data['contact_person'],
                'active' => $data['active'],
                'system_access' => $data['system_access'] ?? true,
                'birthday' => $data['birthday']
            ];

            // Création de l'employé
            $employee = $this->employee_repository->createEmployee($employeeData);

            // Génération et hashage du mot de passe temporaire
            $temp_pwd = generateRandomString();
            $hashed_pwd = Hash::make($temp_pwd);

            // Préparation des données utilisateur
            $user_data = [
                'last_name' => $data['last_name'],
                'first_name' => $data['first_name'],
                'email' => $data['email'],
                'password' => $hashed_pwd,
                'temp_pwd' => $temp_pwd,
                'is_true_password' => false,
                'target_id' => $employee->id,
                'target_type' => get_class($employee),
                'email_verified_at' => $data['email_verified_at'] ?? Carbon::now(),
                'roles' => $data['roles'],
            ];

            // Création de l'utilisateur et attribution des rôles
            $user = $this->user_repository->createUser($user_data);
            $user->syncRoles($data['roles']);

            // Ajout du mot de passe temporaire pour retour
            $user->temp_pwd = $temp_pwd;

            return $user;
        });
    }

    /*public function storeUser($data): User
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
    }*/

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
