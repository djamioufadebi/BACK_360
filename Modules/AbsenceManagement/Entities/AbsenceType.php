<?php

namespace Modules\AbsenceManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AbsenceType extends Model
{
    use HasFactory;

    protected $fillable = [];
    
    protected static function newFactory()
    {
        return \Modules\AbsenceManagement\Database\factories\AbsenceTypeFactory::new();
    }
}
