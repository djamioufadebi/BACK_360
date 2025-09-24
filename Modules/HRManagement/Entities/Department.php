<?php

namespace Modules\HRManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory, HasUuid, TrackUser;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'code',
        'responsible_id',
        'parent_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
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
     * Obtenir toutes les affectations de courrier pour cet employé.
     */
    public function mailAssignments()
    {
        return $this->morphToMany(MailAssignment::class, 'assignable');
    }


    /**
     * Obtenir la catégorie parente
     *
     * @return void
     */
    public function parent()
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }


    /**
     * Obtenir les départements enfant
     *
     * @return void
     */
    public function children()
    {
        return $this->hasMany(Department::class, 'parent_id');
    }

    /**
     * Pour charger toute la hiérarchie récursive
     *
     * @return HasMany
     */
    public function childrenRecursive(): HasMany
    {
        return $this->children()->with('childrenRecursive', 'employees');
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function responsible()
    {
        return $this->belongsTo(Employee::class, 'responsible_id');
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
