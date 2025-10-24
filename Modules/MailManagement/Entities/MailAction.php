<?php

namespace Modules\MailManagement\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MailAction extends Model
{
    use HasFactory;

    protected $fillable = ['code','label_fr','label_en','category','severity','is_user_visible'];
}
