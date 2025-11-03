<?php

namespace Modules\AccessManagement\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'uuid' => $this->uuid,
            'last_name' => $this->last_name,
            'first_name' => $this->first_name,
            'email' => $this->email,
            'is_true_password' => $this->is_true_password,
            'temp_pwd' => $this->temp_pwd,
            'profile' => $this->target ? $this->target : null,
            // Pour les rôles : on vérifie si la relation 'roles' a été chargée
            'roles' => $this->whenLoaded('roles', function () {
                return $this->roles->map(function ($role) {
                    return [
                        'name' => $role->name,
                        'label' => $role->label,
                    ];
                });
            }),
            'permissions' => $this->when($this->relationLoaded('roles'), function () {
                return $this->getAllPermissions()->map(function ($permission) {
                    return [
                        'name' => $permission->name,
                        'label' => $permission->label,
                    ];
                });
            })
        ];
    }
}
