<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Port extends Model
{
  use HasFactory;

  protected $fillable = [
    'region_id',
    'country_id',
    'name',
    'status',
    'latitude',
    'longitude',
  ];

  protected $casts = [
    'latitude' => 'float',
    'longitude' => 'float',
  ];
}

