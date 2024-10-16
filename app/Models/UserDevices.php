<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDevices extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'device_ip',
        'device_type',
        'device_session_id',
    ];
}
