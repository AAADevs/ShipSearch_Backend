<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CargoVesselMatch extends Model
{
  protected $table = 'cargo_vessel_matches';

  protected $fillable = [
    'cargo_id',
    'vessel_id',
    'direction',
    'score',
    'factor_breakdown',
    'settings_version',
    'computed_at',
  ];

  protected $casts = [
    'score' => 'float',
    'factor_breakdown' => 'array',
    'computed_at' => 'datetime',
  ];
}
