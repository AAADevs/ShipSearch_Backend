<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EarlyAccess extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_name',
        'last_name',
        'personal_email',
        'company_email',
        'phone_number'
    ];
}
