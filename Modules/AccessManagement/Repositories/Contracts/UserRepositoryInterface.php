<?php

namespace Modules\AccessManagement\Repositories\Contracts;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface UserRepositoryInterface
{
    public function getAllUsers(Request $request): AnonymousResourceCollection;

    public function getUserByUuid($uuid): User;

    public function getUserByEmail($email): User;

    public function getAuthenticatedUser(): ?User;

    public function createUser($user_data): User;

    public function existsByEmail($email): bool;

    public function updateUser($uuid, $user_data): User;

    public function deleteUser($uuid): bool;

    public function updatePassword(User $user, $new_password): bool;

    public function setIsTruePassword(User $user, $status): bool;

    public function getAllAdmins(): Collection;
}
