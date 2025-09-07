<?php

namespace Modules\HRManagement\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\HRManagement\Entities\Employee;
use Modules\AdministrativeManagement\Constants\EntityConstants;
use Modules\AdministrativeManagement\Emails\EntityNotificationMail;

class UserAssignmentService
{
    protected $entityType;

    public function __construct(string $entityType)
    {
        if (!array_key_exists($entityType, EntityConstants::ENTITIES)) {
            throw new Exception("Type d'entité '{$entityType}' non supporté.");
        }
        $this->entityType = $entityType;
    }

    /**
     * Ajoute des utilisateurs à une entité.
     */
    public function addUsers($entity, array $employeeIds)
    {
        $entityModel = EntityConstants::ENTITIES[$this->entityType]['model'];
        $relation = EntityConstants::ENTITIES[$this->entityType]['relation'];

        $entity->load($relation);
        $currentEmployees = $entity->{$relation}()->pluck('id')->toArray();
        $newEmployees = array_diff($employeeIds, $currentEmployees);

        if (!empty($newEmployees)) {
            $entity->{$relation}()->attach($newEmployees);
            $this->sendNotification($entity, $newEmployees, 'added');
        }

        return $entity->fresh([$relation]);
    }

    /**
     * Supprime des utilisateurs d'une entité.
     */
    public function removeUsers($entity, array $employeeIds)
    {
        $relation = EntityConstants::ENTITIES[$this->entityType]['relation'];

        $entity->load($relation);
        $currentEmployees = $entity->{$relation}()->pluck('id')->toArray();
        $toRemove = array_intersect($employeeIds, $currentEmployees);

        if (!empty($toRemove)) {
            $entity->{$relation}()->detach($toRemove);
            $this->sendNotification($entity, $toRemove, 'removed');
        }

        return $entity->fresh([$relation]);
    }

    /**
     * Envoie une notification aux utilisateurs.
     */
    protected function sendNotification($entity, array $employeeIds, string $action)
    {
        $employees = Employee::whereIn('id', $employeeIds)->get();

        foreach ($employees as $employee) {
            $emailData = [
                'entity_title' => $entity->title ?? $entity->name ?? 'Entité',
                'content' => $entity->content ?? 'Aucun contenu disponible',
                'action' => $action,
                'url' => url(EntityConstants::ENTITIES[$this->entityType]['route_prefix'] . '/' . $entity->uuid),
                'employee_name' => ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? ''),
            ];

            try {
                Mail::to($employee->email)->queue(new EntityNotificationMail($entity, $emailData, $this->entityType));
                Log::info("Notification mise en file pour {$employee->email} (action: {$action}, type: {$this->entityType})");
            } catch (Exception $e) {
                Log::error("Échec de la mise en file pour {$employee->email}: " . $e->getMessage());
            }
        }
    }
}