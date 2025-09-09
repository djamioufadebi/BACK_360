<?php

namespace Modules\HRmanagement\Services;
use Illuminate\Support\Facades\Mail;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notification;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Collection;
use Modules\AdministrativeManagement\Entities\ServiceNote;
use Modules\AdministrativeManagement\Notifications\ServiceNoteNotification;

class NotificationService 
{
   /**
     * Envoi d'une notification par e-mail à une liste d'employés.
     *
     * @param Model $entity L'entité concernée (ex. Group, ServiceNote)
     * @param array $employees Les identifiants des employés (id ou uuid)
     * @param string $action L'action effectuée (ex. 'added', 'removed', 'published')
     * @param string $mailableClass La classe Mailable à utiliser (ex. GroupMail::class)
     * @param callable|null $dataCallback Callback pour personnaliser les données d'e-mail (optionnel)
     * @return void
     */
    public function sendNotification(
        Model $entity,
        array $employees,
        string $action,
        string $mailableClass,
        ?callable $dataCallback = null
    ): void {
        $employeesData = $this->findEmployees($employees);

        //dd($employeesData, );


        foreach ($employeesData as $employee) {
            $baseData = [
                'entity' => $entity,
                'action' => $action,
                'employee_name' => trim("{$employee->first_name} {$employee->last_name}"),
            ];

            // Ajouter des données spécifiques via le callback si fourni
            $emailData = $dataCallback ? $dataCallback($baseData, $employee, $entity) : $baseData;
            Mail::to($employee->email)->queue(new $mailableClass($emailData, $entity));
        }
    }

    /**
     * Récupère les employés à partir de leurs identifiants.
     *
     * @param array $employees Les identifiants des employés
     * @return Collection
     */
    protected function findEmployees(array $employees): Collection
    {
        return Employee::whereIn('id', $employees)->get();
    }
}