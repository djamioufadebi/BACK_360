<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceNote extends Model
{

    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title',
        'content',
        'status',
        'audience_type',
        'published_at',
        'expiration_date',
        'created_by',
        'updated_by',
        'status'
    ];

    public function recipients()
    {
        return $this->belongsToMany(Employee::class, 'services_note_recipients', 'note_id', 'employee_id')
                    ->withPivot('seen_at');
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

}
