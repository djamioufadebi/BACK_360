<?php

namespace Modules\HRManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Group;
use Modules\FileManagement\Entities\Document;
use Modules\HRManagement\Entities\Department;
use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Modules\AdministrativeManagement\Entities\Event;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\AdministrativeManagement\Entities\Discussion;


class Employee extends Model
{
    use HasFactory, HasUuid, TrackUser;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'last_name',
        'first_name',
        'phone',
        'birthday',
        'email',
        'department_id',
        'created_by',
        'updated_by',
        'matricule',
        'cnss_number',
        'ifu',
        'marital_status',
        'sex',
        'address',
        'seniority',
        'picture_path',
        'nationality',
        'contact_person',
        'active',
        'system_access',
        'is_responsible',
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'birthday' => 'datetime',
        'seniority' => 'datetime',
        'active' => 'boolean',
        'system_access' => 'boolean',
        'is_responsible' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'employee_group', 'employee_id', 'group_id');
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_recipient', 'employee_id', 'event_id');
    }

    public function discussions(): BelongsToMany
    {
        return $this->belongsToMany(Discussion::class, 'employee_discussion', 'employee_id', 'discussion_id');
    }

    /**
     * Obtenir l'utilisateur associé à l'employé
     *
     * @return MorphOne
     */
    public function user(): MorphOne
    {
        return $this->morphOne(User::class, 'target');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }


    /**
     * Obtenir toutes les affectations de courrier pour cet employé.
     */
    public function mailAssignments()
    {
        return $this->morphToMany(MailAssignment::class, 'assignable');
    }

    /**
     * Obtenir le nom de la colonne pour la résolution implicite du modèle de route.
     * C'est la méthode clé pour le Route Model Binding par UUID.
     *
     * @return string
     */
    public function getRouteKeyName(): string
    {
        return 'uuid'; 
    }

    public function document(): MorphMany
    {
        return $this->morphMany(Document::class, 'target');
    }

}
