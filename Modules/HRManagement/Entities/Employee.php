<?php

namespace Modules\HRManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Department;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
        'department_uuid',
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
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'uuid' => 'string',
        'department_uuid' => 'string',
        'last_name' => 'string',
        'first_name' => 'string',
        'phone' => 'string',
        'birthday' => 'date',
        'email' => 'string',
        'created_by' => 'integer',
        'updated_by' => 'integer',
        'matricule' => 'string',
        'cnss_number' => 'string',
        'ifu' => 'string',
        'marital_status' => 'string',
        'sex' => 'string',
        'address' => 'string',
        'seniority' => 'date',
        'picture_path' => 'string',
        'nationality' => 'string',
        'contact_person' => 'string',
        'active' => 'boolean',
        'system_access' => 'boolean',
    ];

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

    /**
     * department
     *
     * @return void
     */
    /*public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }*/



    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_uuid', 'uuid');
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


}
