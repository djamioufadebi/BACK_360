<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Relations\Relation;

trait AccessControlTrait
{
    /**
     * Vérifie si l'utilisateur authentifié est autorisé à accéder à une ressource.
     *
     * @param Model $resource La ressource à vérifier (e.x : Discussion, Project)
     * @param string $relation La relation pivot à vérifier (e.x : 'employees', 'members')
     * @param string $targetModel Le modèle cible de la relation (e.x : Employee::class)
     * @param array $authorizedRoles Les rôles autorisés sans vérification de relation (e.x : ['admin', 'super_admin'])
     * @throws AuthorizationException Si l'utilisateur n'est pas autorisé
     * @return void
     */
    protected function authorizeResourceAccess(
        Model $resource,
        string $relation,
        string $targetModel,
        array $authorizedRoles = ['admin', 'super_admin']
    ): void {
        $user = auth()->user();

        $user->loadMissing('roles');
        $hasAuthorizedRole = $user->hasAnyRole($authorizedRoles); 

        if ($hasAuthorizedRole) {
            return;
        }

        // Récupérer le modèle cible (e.x : Employee) pour les non-admins
        $target = $this->getTargetByUser($targetModel, $authorizedRoles);
        if (!$target) {
            throw new AuthorizationException('Accès non autorisé : aucun profil cible associé.', 403);
        }

        // Charger la relation pivot pour vérifier la participation
        $resource->loadMissing($relation);
        $relationInstance = $resource->$relation;
        if (!$relationInstance->contains($target->id)) {
            throw new AuthorizationException('Vous n\'avez pas accès à cette ressource.', 403);
        }
    }

    /**
     * Récupère le modèle cible (e.g., Employee) lié à l'utilisateur authentifié.
     * Retourne null pour les utilisateurs avec des rôles autorisés.
     *
     * @param string $targetModel Le modèle cible (e.g., Employee::class)
     * @param array $authorizedRoles Les rôles autorisés (e.g., ['admin', 'super_admin'])
     * @return ?Model
     */
    protected function getTargetByUser(string $targetModel, array $authorizedRoles = ['admin', 'super_admin']): ?Model
    {
        $user = auth()->user();

        // Charger les rôles pour vérifier les autorisations
        $user->loadMissing('roles');
        if ($user->hasAnyRole($authorizedRoles)) {
            return null;
        }

        // Récupérer le modèle cible via la relation polymorphique
        $target = $user->target;

        // Vérifier que le modèle cible correspond au type attendu
        if ($target && !$target instanceof $targetModel) {
            return null;
        }

        if (is_null($target)) {
            return null;
        }

        return $target;
    }
    
}