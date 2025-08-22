<?php

namespace Modules\AdministrativeManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasUuid;
use App\Traits\TrackUser;

class Contact extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'uuid',
        'full_name',
        'type',
        'function',
        'organization',
        'phone',
        'email',
        'address',
        'city',
        'country',
        'notes',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'uuid' => 'string',
        'type' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
}
