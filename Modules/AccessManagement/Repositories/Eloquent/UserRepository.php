<?php

namespace Modules\AccessManagement\Repositories\Eloquent;

use App\Models\User;
use App\Traits\DynamicQueryTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Collection;
use Modules\AccessManagement\Transformers\UserResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AccessManagement\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    use DynamicQueryTrait;
    public function getAllUsers(Request $request): AnonymousResourceCollection
    {
        $query = User::query();
        $query->with(['target', 'roles']);

        // Appliquer la condition target_id uniquement si des utilisateurs existent avec target_id
        // $hasTargetUsers = User::whereNotNull('target_id')->exists();
        // if ($hasTargetUsers) {
        //     $query->whereNotNull('target_id');
        // } else {
        //     Log::warning('Aucun utilisateur avec target_id non null trouvé.');
        // }

        $searchable = ['last_name', 'first_name', 'email'];
        $query = $this->applyDynamicSearch($query, $request, $searchable);
        $users  = $this->applyDynamicPagination($query, $request, $searchable);
        return UserResource::collection($users);
    }

    public function createUser($data): User
    {
        $user = User::create($data);
        return $user;
    }

    public function existsByEmail($email): bool
    {
        return User::where('email', $email)->exists();
    }

    public function getUserByUuid($uuid): User
    {
        $user = User::with('target', 'roles')->where('uuid', $uuid)->first();
        if (!$user) {
            throw new ModelNotFoundException("User not found with uuid: {$uuid}");
        }
        return $user;
    }

    public function findByEmail(string $email): ?User
    {
        return User::with('target', 'roles')->where('email', $email)->first();
    }

    public function getUserByEmail($email): User
    {

        $user = $this->findByEmail($email);
        if (!$user) {
            throw new ModelNotFoundException("User not found with email: {$email}");
        }
        return $user;
    }

    public function getAuthenticatedUser(): ?User
    {
        $user = Auth::guard('api')->user();
        if (!$user) {
            return null;
        }

        // Charger les relations
        $user->loadMissing([
            'roles.permissions',
            'target.department',
        ]);

        return $user;
    }

    // public function getAuthenticatedUser(): ?User
    // {
    //     $user = Auth::guard('api')->user();
    //     return $user;
    // }

    public function updateUser($uuid, $user_data): User
    {
        $user = $this->getUserByUuid($uuid);
        // if (isset($user_data['roles']) && is_array($user_data['roles'])) {
        //     // $user->syncRoles($user_data['roles'], 'api');
        //     $user->syncRoles($user_data['roles'], 'api');
        // }
        $user->update($user_data);
        $user->syncRoles($user_data['roles']);
        return $user;
    }

    public function deleteUser($uuid): bool
    {
        $user = $this->getUserByUuid($uuid);
        $deleted = $user->delete();

        return $deleted;
    }

    public function updatePassword(User $user, $new_password): bool
    {
        $user->password = Hash::make($new_password);
        return $user->save();
    }

    public function setIsTruePassword(User $user, $status): bool
    {
        $user->is_true_password = $status;
        return $user->save();
    }

    public function getAllAdmins(): Collection
    {
        return User::role('admin')->get();
    }
}
