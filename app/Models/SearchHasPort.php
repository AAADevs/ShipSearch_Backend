<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SearchHasPort extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'search_id',
        'port_id',
        'data_type',
    ];
}
