<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemEvents extends Model
{
    protected $fillable = [
        'name',
        'tag',
        'description',
        'provides',
        'email_ids',
        'modified_by',
        'status',
    ];
}
