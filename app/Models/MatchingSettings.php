<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchingSettings extends Model
{
  public const TYPE_CARGO_TO_VESSEL = 1;
  public const TYPE_VESSEL_TO_CARGO = 2;

  protected $table = 'matching_settings';

  protected $fillable = ['type', 'settings'];

  protected $casts = [
    'settings' => 'array',
  ];

  public static function defaults(): array
  {
    return [
      'enabled' => true,
      'min_score' => 40,
      'max_results' => 50,
      'config_version' => 1,
      'weights' => [
        'load_port' => 25,
        'discharge_port' => 20,
        'load_country' => 8,
        'discharge_country' => 8,
        'load_region' => 4,
        'discharge_region' => 4,
        'laycan' => 15,
        'dwt_quantity' => 15,
        'cargo_vessel_type' => 20,
        'charter_type' => 3,
        'distance' => 8,
      ],
      'tolerances' => [
        'laycan_slack_days' => 7,
        'dwt_over_tolerance_pct' => 15,
        'dwt_min_utilisation_pct' => 50,
        'max_distance_nm' => 500,
      ],
      'rules' => [
        'require_type_compatibility' => true,
        'require_active_laycan' => true,
        'exclude_same_company' => false,
      ],
    ];
  }

  public static function forType(int $type): array
  {
    $row = static::where('type', $type)->first();

    return $row ? array_merge(self::defaults(), $row->settings ?? []) : self::defaults();
  }
}
