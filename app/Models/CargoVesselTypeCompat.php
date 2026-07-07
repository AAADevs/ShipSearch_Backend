<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CargoVesselTypeCompat extends Model
{
  protected $table = 'cargo_vessel_type_compat';

  protected $fillable = [
    'cargo_type_id',
    'vessel_type_id',
    'score',
  ];

  protected $casts = [
    'score' => 'float',
  ];
}
