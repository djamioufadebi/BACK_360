<?php

namespace Modules\FileManagement\Entities;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Document extends Model
{
    use HasFactory, HasUuid;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'target_id',
        'target_type',
        'document_path',
        'document_title',
        'document_type',
        'file_size'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * target
     *
     * @return MorphTo
     */
    public function target(): MorphTo
    {
        return $this->morphTo();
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
