<?php

namespace Modules\AdministrativeManagement\Transformers\EventReport;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AdministrativeManagement\Transformers\Event\EventResource;
use Modules\HRManagement\Entities\Employee;
use Modules\MailManagement\Entities\Contact;
use Modules\HRManagement\Transformers\Employee\EmployeeResource;
use Modules\AccessManagement\Transformers\UserResource;

class EventReportResource extends JsonResource
{
    public function toArray($request)
    {
        // Logique de récupération des noms pour la liste de présence
        // (Identique à celle utilisée pour votre PDF)
        $attendance = is_array($this->attendance_sheet)
            ? $this->attendance_sheet
            : json_decode($this->attendance_sheet ?? '[]', true);

        $formattedAttendance = [];
        
        if (!empty($attendance)) {
            foreach ($attendance as $p) {
                // Si le nom est déjà sauvegardé en dur dans le JSON, on l'utilise
                if (!empty($p['name']) && $p['name'] !== '—') {
                    $formattedAttendance[] = $p;
                    continue;
                }

                // Sinon, on cherche via l'UUID (rétrocompatibilité)
                $uuid = $p['uuid'] ?? null;
                if ($uuid) {
                    $person = Employee::where('uuid', $uuid)->first()
                        ?? Contact::where('uuid', $uuid)->first();

                    if ($person) {
                        $p['name'] = $person->full_name ?? ($person->first_name . ' ' . $person->last_name);
                        $p['email'] = $person->email ?? $p['email'] ?? null;
                        
                        // Détermine le type/entreprise
                        if ($person instanceof Employee) {
                            $p['type'] = 'interne';
                            $p['company'] = 'Interne';
                        } else {
                            $p['type'] = 'externe';
                            $p['company'] = $person->company?->name ?? ($person->organization ?? 'Externe');
                        }
                    }
                }
                $formattedAttendance[] = $p;
            }
        }

        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'code' => $this->code,
            'event_id' => $this->event_id,
            'event' => new EventResource($this->whenLoaded('event')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'validator' => new UserResource($this->whenLoaded('validator')),

            'attendance_sheet' => $formattedAttendance, 
            'extra_participants' => $this->extra_participants,
            'actual_schedule' => $this->actual_schedule,
            'document_path' => $this->document_path,
            'status' => $this->status,
            'validated' => $this->validated,
            'created_at' => $this->created_at,

            'discussion_points' => $this->discussion_points,
            'follow_up_actions' => $this->follow_up_actions,

            'objective' => $this->objective,
            'results' => $this->results,
            'recommandations' => $this->recommandations,
            'proceedings' => $this->proceedings,

            'training_objective' => $this->training_objective,
            'training_proceedings' => $this->training_proceedings,
            'training_evaluation' => $this->training_evaluation,
            'training_results' => $this->training_results,
            'training_difficulties' => $this->training_difficulties,
            'training_recommendations' => $this->training_recommendations,
        ];
    }
}