<?php

namespace Modules\AdministrativeManagement\Http\Requests\Event;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        // --- 1) Mapping participants/UUIDs -> IDs (indépendant de la normalisation) ---
        $employees = $this->employees;
        if ($this->has('employees') && is_array($this->employees)) {
            $employees = Employee::whereIn('uuid', $this->employees)
                ->pluck('id')->toArray();
        }

        $hostId = $this->filled('host_uuid')
            ? User::where('uuid', $this->host_uuid)->value('id')
            : null;

        $reportWriterId = $this->filled('report_writer_uuid')
            ? Employee::where('uuid', $this->report_writer_uuid)->value('id')
            : null;

        $moderatorId = $this->filled('moderator_uuid')
            ? Employee::where('uuid', $this->moderator_uuid)->value('id')
            : null;

        $trainerId = $this->filled('trainer_uuid')
            ? Employee::where('uuid', $this->trainer_uuid)->value('id')
            : null;

        // --- 2) Normalisation de l'horaire -> TOUJOURS exécutée ---
        $schedule = $this->input('event_schedule', []);
        $rootOption = $this->input('schedule_option');

        if (!isset($schedule['schedule_option']) && $rootOption) {
            $schedule['schedule_option'] = $rootOption;
        }

        // Fallback éventuel vers schedule_data
        if (!$schedule && $this->has('schedule_data') && $this->has('schedule_option')) {
            $schedule = [
                'schedule_option' => $this->schedule_option,
                'dates' => $this->schedule_data,
            ];
        }

        // -> Normalise vers start_datetime/end_datetime (Y-m-d H:i:s)
        $schedule = $this->normalizeSchedule($schedule);

        // --- 3) Fusion finale ---
        $this->merge([
            'employees'        => $employees,
            'host_id'          => $hostId,
            'report_writer_id' => $reportWriterId,
            'moderator_id'     => $moderatorId,
            'trainer_id'       => $trainerId,

            'is_active'    => filter_var($this->is_active, FILTER_VALIDATE_BOOLEAN),
            'is_archived'  => filter_var($this->is_archived, FILTER_VALIDATE_BOOLEAN),
            'is_started'   => filter_var($this->is_started, FILTER_VALIDATE_BOOLEAN),
            'is_published' => filter_var($this->is_published, FILTER_VALIDATE_BOOLEAN),

            'schedule_option' => $schedule['schedule_option'] ?? null,
            'event_schedule'  => $schedule ?: null,
        ]);
    }


    // protected function prepareForValidation()
    // {
    //     //employees et/ou host
    //     if ($this->has('employees') && is_array($this->employees) ) {
    //         // On récupère les IDs des employés en fonction des UUIDs fournis
    //         $employees = Employee::whereIn('uuid', $this->employees)
    //             ->pluck('id')
    //             ->toArray();

    //         // Ajouter l'ID de l'hôte si un UUID est fourni (optionnel)
    //         if ($this->has('host_uuid') && isset($this->host_uuid) && !empty($this->host_uuid)) {
    //             $hostId = User::where('uuid', $this->host_uuid)->pluck('id')->first();
    //         } else {
    //             $hostId = null;
    //         }

    //         //report_writer_id
    //         if ($this->has('report_writer_uuid') && isset($this->report_writer_uuid) && !empty($this->report_writer_uuid)) {
    //             $reportWriterId = Employee::where('uuid', $this->report_writer_uuid)->pluck('id')->first();
    //         } else {
    //             $reportWriterId = null;
    //         }

    //         //moderator
    //         if ($this->has('moderator_uuid') && isset($this->moderator_uuid) && !empty($this->moderator_uuid)) {
    //             $moderatorId = Employee::where('uuid', $this->moderator_uuid)->pluck('id')->first();
    //         } else {
    //             $moderatorId = null;
    //         }

    //         //trainer
    //         if ($this->has('trainer_uuid') && isset($this->trainer_uuid) && !empty($this->trainer_uuid)) {
    //             $trainerId = Employee::where('uuid', $this->trainer_uuid)->pluck('id')->first();
    //         } else {
    //             $trainerId = null;
    //         }


    //          // Source possible A: event_schedule + schedule_option
    //         $schedule = $this->input('event_schedule', []);
    //         $rootOption = $this->input('schedule_option');

    //         if (!isset($schedule['schedule_option']) && $rootOption) {
    //             $schedule['schedule_option'] = $rootOption;
    //         }

    //           // Source possible B: ancien schéma schedule_data (fallback)
    //         if (!$schedule && $this->has('schedule_data') && $this->has('schedule_option')) {
    //             $schedule = [
    //                 'schedule_option' => $this->schedule_option,
    //                 'dates' => $this->schedule_data,
    //             ];
    //         }

    //         // Normaliser -> start_datetime / end_datetime (Y-m-d H:i:s)
    //         $schedule = $this->normalizeSchedule($schedule);

    //         $this->merge([
    //             'employees' => $employees,
    //             'host_id' => $hostId,
    //             'report_writer_id' => $reportWriterId,
    //             'moderator_id' => $moderatorId,
    //             'trainer_id' => $trainerId,
    //             'is_active' => filter_var($this->is_active, FILTER_VALIDATE_BOOLEAN),
    //             'is_archived' => filter_var($this->is_archived, FILTER_VALIDATE_BOOLEAN),
    //             'is_started' => filter_var($this->is_started, FILTER_VALIDATE_BOOLEAN),
    //             'is_published' => filter_var($this->is_published, FILTER_VALIDATE_BOOLEAN),
    //             'schedule_option' => $schedule['schedule_option'] ?? null,
    //             'event_schedule'  => $schedule ?: null,
    //         ]);
    //     }
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'subject' => ['nullable', 'string'],
            'type' => ['required', 'string', 'in:meeting,training,conference,party,others'],
            'status' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable', 'after:start_time'],
            'duration_minutes' => ['nullable'],
            'participants_limit' => ['nullable'],
            'host_id' => ['nullable', 'exists:users,id'],
            'event_tags' => ['nullable', 'array'],
            'agenda_items' => ['nullable', 'array'],
            'external_moderator' => ['nullable', 'array'],
            'external_trainer' => ['nullable', 'array'],
            'external_participant' => ['nullable', 'array'],
            'employees' => ['nullable', 'array', 'exists:employees,id'],
            'report_writer_id' => ['nullable', 'exists:employees,id'],
            'moderator_id' => ['nullable', 'exists:employees,id'],
            'employees.*' => ['integer'],
            'is_started' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'is_archived' => ['nullable', 'boolean'],
            'archived_at' => ['nullable'],
            'archived_by' => ['nullable', 'exists:employees,id'],
            'agenda' => ['nullable', 'string'],
            'decision_points' => ['nullable', 'string'],
            'trainer_id' => ['nullable',  'exists:employees,id'],
            'course_materials' => ['nullable', 'string'],
            'duration_hours' => ['nullable', 'integer'],
            'speakers' => ['nullable', 'string'],
            'registration_link' => ['nullable', 'string'],
            'venue_details' => ['nullable', 'string'],
            'theme' => ['nullable', 'string'],
            'catering_provider' => ['nullable', 'string'],
            'custom_fields' => ['nullable', 'array'],
            // Accès rapide
            'schedule_option' => ['nullable', Rule::in(['periods', 'single_dates'])],

            // Corps JSON unifié
            'event_schedule'                 => ['nullable', 'array'],
            'event_schedule.schedule_option' => ['nullable', Rule::in(['periods', 'single_dates'])],
            'event_schedule.dates'           => ['nullable', 'array'],

            // Les créneaux
            'event_schedule.dates.*.start_datetime' => ['nullable'],
            'event_schedule.dates.*.end_datetime'   => ['nullable'],

        ];
    }


    private function normalizeSchedule(?array $schedule): ?array
    {
        if (!$schedule || !isset($schedule['schedule_option']) || !isset($schedule['dates']) || !is_array($schedule['dates'])) {
            return null;
        }

        $option = $schedule['schedule_option'];
        $dates  = $schedule['dates'];
        $out    = ['schedule_option' => $option, 'dates' => []];

        // Helper parse
        $toYmdHis = function (?string $date, ?string $time): ?string {
            if (!$date || !$time) return null;
            try {
                return Carbon::parse(trim($date) . ' ' . trim($time))->format('Y-m-d H:i:s');
            } catch (\Throwable $e) {
                return null;
            }
        };

        if ($option === 'single_dates') {
            foreach ($dates as $row) {
                // accepte déjà normalisé
                if (isset($row['start_datetime'], $row['end_datetime'])) {
                    $sd = $row['start_datetime'];
                    $ed = $row['end_datetime'];
                } else {
                    $sd = $toYmdHis($row['date_of_day'] ?? null, $row['start_time'] ?? null);
                    $ed = $toYmdHis($row['date_of_day'] ?? null, $row['end_time']   ?? null);
                }
                if ($sd && $ed) {
                    $out['dates'][] = ['start_datetime' => $sd, 'end_datetime' => $ed];
                }
            }
        } 
        // elseif ($option === 'periods') {
        //     foreach ($dates as $row) {
        //         // Forme imbriquée propre
        //         if (isset($row['start']) && isset($row['end'])) {
        //             $sd = $toYmdHis($row['start']['date'] ?? null, $row['start']['start_time'] ?? null);
        //             $ed = $toYmdHis($row['end']['date']   ?? null, $row['end']['end_time']     ?? null);
        //         } else {
        //             // Forme aplatie (préfixes explicites)
        //             $sd = $toYmdHis($row['start_date'] ?? null, $row['start_start_time'] ?? ($row['start_time'] ?? null));
        //             $ed = $toYmdHis($row['end_date']   ?? null, $row['end_end_time']   ?? ($row['end_time']   ?? null));
        //         }
        //         if ($sd && $ed) {
        //             $out['dates'][] = ['start_datetime' => $sd, 'end_datetime' => $ed];
        //         }
        //     }
        // }
        elseif ($option === 'periods') {
        foreach ($dates as $row) {
            // Forme "propre"
            if (isset($row['start']) && isset($row['end'])) {
                $sDate  = $row['start']['date'] ?? null;
                $sStart = $row['start']['start_time'] ?? null;
                $sEnd   = $row['start']['end_time'] ?? null;

                $eDate  = $row['end']['date'] ?? null;
                $eStart = $row['end']['start_time'] ?? null;
                $eEnd   = $row['end']['end_time'] ?? null;
            } else {
                // Forme aplatie
                $sDate  = $row['start_date'] ?? null;
                $sStart = $row['start_start_time'] ?? ($row['start_time'] ?? null);
                $sEnd   = $row['start_end_time']   ?? null;

                $eDate  = $row['end_date'] ?? null;
                $eStart = $row['end_start_time'] ?? null;
                $eEnd   = $row['end_end_time']   ?? ($row['end_time'] ?? null);
            }

            // Datetimes "globaux" (pour bornes et validations)
            $sd = $toYmdHis($sDate, $sStart);
            $ed = $toYmdHis($eDate, $eEnd);

            if ($sd && $ed) {
                $out['dates'][] = [
                    // pour bornes/validations
                    'start_datetime' => $sd,
                    'end_datetime'   => $ed,

                    // 🔸 on conserve aussi les 2 bords, AU FORMAT QUE TU VEUX
                    'start_date' => [
                        'date'            => $sDate,
                        'start_datetime'  => $sStart, // HH:MM:SS
                        'end_datetime'    => $sEnd,   // HH:MM:SS
                    ],
                    'end_date' => [
                        'date'            => $eDate,
                        'start_datetime'  => $eStart, // HH:MM:SS
                        'end_datetime'    => $eEnd,   // HH:MM:SS
                    ],
                ];
            }
        }
        }

        return count($out['dates']) ? $out : null;
    }


    // public function withValidator($validator)
    // {
    //     $validator->after(function ($v) {
    //         $schedule = $this->input('event_schedule');
    //         if (!$schedule || empty($schedule['dates'])) return;

    //         foreach ($schedule['dates'] as $i => $row) {
    //             try {
    //                 $start = Carbon::createFromFormat('Y-m-d', $row['start_datetime']);
    //                 $end   = Carbon::createFromFormat('Y-m-d', $row['end_datetime']);
    //                 if ($end->lte($start)) {
    //                     $v->errors()->add("event_schedule.dates.$i.end_datetime", "L'élément #" . ($i + 1) . " : end_datetime doit être après start_datetime.");
    //                 }
    //             } catch (\Throwable $e) {
    //                 $v->errors()->add("event_schedule.dates.$i", "L'élément #" . ($i + 1) . " a un format invalide (Y-m-d H:i:s).");
    //             }
    //         }
    //     });
    // }


    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required' => 'Le champ titre est requis.',
            // 'type.in' => 'Le type doit être "meeting", "training", "conference", "party" ou "others".',
            'status.in' => 'Le statut doit être "draft", "published" ou "completed".',
            'location.required' => 'Le champ lieu est requis.',
            'start_time.required' => 'Le champ date de début est requis.',
            'end_time.required' => 'Le champ date de fin est requis.',
            'end_time.after' => 'La date de fin doit être après la date de début.',
            'duration_minutes.integer' => 'La durée doit être un nombre entier.',
            'participants_limit.integer' => 'La limite de participants doit être un nombre entier.',
            'host_id.exists' => 'L\'hôte spécifié n\'existe pas.',
            'created_by.exists' => 'L\'utilisateur créateur n\'existe pas.',
            'event_tags.array' => 'Les tags de l\'événement doivent être un tableau.',
            'event_tags.*.string' => 'Chaque tag doit être une chaîne de caractères.',
            'employees.exists' => 'Un ou plusieurs employés n\'existent pas.',
            'moderator_id.exists' => 'L\'animateur spécifié n\'existe pas.',
            'report_writer_id.exists' => 'Le redacteur du rapport spécifié n\'existe pas.',
        ];
    }
}
