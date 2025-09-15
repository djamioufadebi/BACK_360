<?php

namespace Modules\AdministrativeManagement\Entities;

use App\Models\User;
use App\Traits\HasUuid;
use App\Traits\TrackUser;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\FileManagement\Entities\Document;

class ServiceNote extends Model
{

    use HasFactory, HasUuid, TrackUser;

    protected $fillable = [
        'title',
        'content',
        'is_active',
        'is_published',
        'audience_type',
        'published_at',
        'expiration_date',
        'status',
        'created_by',
        'updated_by',
        'document_path'
    ];


    protected $casts = [
        'is_active' => 'boolean',
        'is_published' => 'boolean',
        'audience_type' => 'string',
        'published_at' => 'datetime',
        'expiration_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function recipients()
    {
        return $this->belongsToMany(Employee::class, 'service_note_recipient', 'note_id', 'employee_id');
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
