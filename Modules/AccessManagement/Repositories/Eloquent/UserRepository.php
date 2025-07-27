<?php

namespace Modules\AccessManagement\Repositories\Eloquent;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Collection;
use Modules\AccessManagement\Transformers\UserResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AccessManagement\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function getAllUsers(Request $request): AnonymousResourceCollection
    {
        $query = User::query();
        $query->with(['target', 'roles']);

        // Appliquer la condition target_id uniquement si des utilisateurs existent avec target_id
        $hasTargetUsers = User::whereNotNull('target_id')->exists();
        if ($hasTargetUsers) {
            $query->whereNotNull('target_id');
        } else {
            Log::warning('Aucun utilisateur avec target_id non null trouvé.');
        }

        $users = customMultipleResearch(
            $query,
            $request->all(),
            ['last_name', 'first_name', 'email'],
            ''
        );

        if ($users->isEmpty()) {
          Log::warning('Aucune donnée utilisateur trouvée avec les filtres appliqués.');
        }

        return UserResource::collection($users);
    }

    /*public function getAllUsers(Request $request): AnonymousResourceCollection
    {
       // return User::with('roles')->where('target_type', '!=', 'ADMIN')->get();
       $query = User::query();
        $query->with(['target', 'roles']);
        //$query->where('target_id', '!=', null);
        $users = customMultipleResearch(
            $query,
            $request->all(),
            ['last_name', 'first_name', 'email'],
            ''
        );
        return UserResource::collection($users);
    }*/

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
        return User::with('target')->where('uuid', $uuid)->firstOrFail();
    }

    public function getUserByEmail($email): User
    {
        return User::with('target')->where('email', $email)->firstOrFail();
    }

    public function getAuthenticatedUser(): ?User
    {
        return Auth::guard('api')->user();
    }

    public function updateUser($uuid, $user_data): User
    {
        $user = $this->getUserByUuid($uuid);
        if (isset($user_data['roles']) && is_array($user_data['roles'])) {
            $user->syncRoles($user_data['roles'], 'api');
        }
        $user->update($user_data);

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
