<?php

namespace Modules\MailManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Assignable extends Model
{
    use HasFactory;
    public $table = 'assignables';
    
}
