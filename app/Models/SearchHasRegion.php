<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SearchHasRegion extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'search_id',
        'region_id',
        'data_type',
    ];
}
