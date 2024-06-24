<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserHasChat extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_uuid',
        'user_id',
        'chat_id',
        'chat_type_id',
        'status',
    ];
}
