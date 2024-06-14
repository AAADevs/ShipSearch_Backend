<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SearchHasCountry extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'search_id',
        'country_id',
        'data_type',
    ];
}
