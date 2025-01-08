<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailingList extends Model
{
    protected $fillable = [
        'user_id',
        'group_id',
        'group_name',
        'group_list',
    ];
}
