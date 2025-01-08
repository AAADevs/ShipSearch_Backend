<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserHasBusiness extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_type_id'
    ];
}
