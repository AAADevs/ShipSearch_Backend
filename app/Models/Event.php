<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'start_datetime',
        'end_datetime',
        'location',
        'description',
        'company_name',
        'company_email',
        'company_phone',
        'company_website',
        'event_images',
        'logo_url',
        'user_id',
        'country_code',
        'dial_code',
        'phone_format',
        'phone_country_name',
    ];
}
