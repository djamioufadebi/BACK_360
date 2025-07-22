<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait TrackUser
{
    /**
     * Boot the trait.
     */
    protected static function bootTrackUser()
    {
        // Lors de la création d'un modèle
        static::creating(function (Model $model) {
            if (Auth::check()) {
                $model->created_by = Auth::id();
                $model->updated_by = Auth::id();
            }
        });

        // Lors de la mise à jour d'un modèle
        static::updating(function (Model $model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });

    }

    /**
     * Get the user who created the model.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the model.
     */
    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
