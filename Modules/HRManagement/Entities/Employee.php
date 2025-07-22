<?php

namespace Modules\HRManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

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
    ];

    /**
     * casts
     *
     * @var array
     */
    protected $casts = [
        'last_name' => 'string',
        'first_name' => 'string',
        'phone' => 'string',
        'birthday' => 'string',
        'email' => 'string',
        'department_id' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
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
    public function department()
    {
        return $this->belongsTo(Department::class);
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
