<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announce extends Model
{
    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'priority',
        'category',
        'visibility_scope',
        'target_departments',
        'published_by',
        'publish_at',
        'expiration_date',
        'is_archived',
        'file_path',
        'created_by',
        'updated_by',
        'status',
        'is_published',
        'is_active',
        'is_archived',
    ];

    protected $casts = [
        'publish_at' => 'datetime',
        'target_departments' => 'array',
        'expiration_date' => 'datetime',
        'file_path' => 'string',
        'created_by' => 'integer',
        'updated_by' => 'integer',
        'status' => 'string',
        'is_published' => 'boolean',
        'is_active' => 'boolean',
        'is_archived' => 'boolean'
    ];

    public function publishedBy()
    {
        return $this->belongsTo(User::class, 'published_by');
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
