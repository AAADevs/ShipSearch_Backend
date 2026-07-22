<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchSettings extends Model
{
    protected $table = 'search_settings';
    protected $fillable = ['type', 'settings'];
    protected $casts = ['settings' => 'array'];

    public const MODE_HYBRID = 'hybrid';
    public const MODE_SCORING_ONLY = 'scoring_only';
    public const MODE_OPERATORS_ONLY = 'operators_only';

    public static function scoringDefaults(int $type): array
    {
        $common = [
            'search_mode' => self::MODE_HYBRID,
            'scoring_enabled' => true,
            'exact_min_score' => 80,
            'similar_min_score' => 40,
            'scoring_candidate_limit' => 500,
            'tolerances' => [
                'laycan_slack_days' => 7,
                'max_distance_nm' => 500,
                'dwt_over_tolerance_pct' => 15,
            ],
            'rules' => [
                'use_type_compatibility' => true,
                'require_type_compatibility' => false,
                'type_compat_min_score' => 0.25,
            ],
        ];

        return match ($type) {
            1 => array_merge($common, [
                'weights' => [
                    'cargo_type' => 20,
                    'load_port' => 25,
                    'discharge_port' => 20,
                    'load_country' => 8,
                    'discharge_country' => 8,
                    'load_region' => 4,
                    'discharge_region' => 4,
                    'laycan' => 15,
                    'distance' => 10,
                ],
            ]),
            2 => array_merge($common, [
                'weights' => [
                    'vessel_type' => 20,
                    'charter_type' => 10,
                    'load_port' => 20,
                    'discharge_port' => 15,
                    'load_country' => 8,
                    'discharge_country' => 8,
                    'load_region' => 4,
                    'discharge_region' => 4,
                    'laycan' => 15,
                    'dwt' => 15,
                    'distance' => 10,
                ],
            ]),
            3 => array_merge($common, [
                'weights' => [
                    'vessel_type' => 25,
                    'port' => 25,
                    'country' => 10,
                    'region' => 10,
                    'dwt' => 15,
                    'date_available' => 10,
                    'last_operation_date' => 5,
                    'light_weight' => 5,
                    'distance' => 10,
                ],
            ]),
            default => $common,
        };
    }

    public static function operatorDefaults(int $type): array
    {
        return match ($type) {
            1 => [
                'search_limit' => 10,
                'similar_operators' => [
                    'loading_region' => 'AND',
                    'loading_country' => 'OR',
                    'loading_port' => 'OR',
                    'discharge_region' => 'OR',
                    'discharge_country' => 'OR',
                    'discharge_port' => 'OR',
                    'laycan_date' => 'OR',
                ],
                'exact_operators' => [
                    'loading_region' => 'AND',
                    'loading_country' => 'AND',
                    'loading_port' => 'AND',
                    'discharge_region' => 'AND',
                    'discharge_country' => 'AND',
                    'discharge_port' => 'AND',
                    'laycan_date' => 'AND',
                ],
            ],
            2 => [
                'search_limit' => 10,
                'similar_operators' => [
                    'vessel_type' => 'AND',
                    'loading_region' => 'AND',
                    'loading_country' => 'OR',
                    'loading_port' => 'OR',
                    'discharge_region' => 'OR',
                    'discharge_country' => 'OR',
                    'discharge_port' => 'OR',
                    'laycan_date' => 'OR',
                    'dwt' => 'OR',
                ],
                'exact_operators' => [
                    'vessel_type' => 'AND',
                    'loading_region' => 'AND',
                    'loading_country' => 'AND',
                    'loading_port' => 'AND',
                    'discharge_region' => 'AND',
                    'discharge_country' => 'AND',
                    'discharge_port' => 'AND',
                    'laycan_date' => 'AND',
                    'dwt' => 'AND',
                ],
            ],
            3 => [
                'search_limit' => 10,
                'similar_operators' => [
                    'region' => 'AND',
                    'country' => 'OR',
                    'port' => 'OR',
                    'dwt' => 'OR',
                    'date_available' => 'OR',
                    'last_operation_date' => 'OR',
                    'light_weight' => 'OR',
                ],
                'exact_operators' => [
                    'region' => 'AND',
                    'country' => 'AND',
                    'port' => 'AND',
                    'dwt' => 'AND',
                    'date_available' => 'AND',
                    'last_operation_date' => 'AND',
                    'light_weight' => 'AND',
                ],
            ],
            default => ['search_limit' => 10, 'similar_operators' => [], 'exact_operators' => []],
        };
    }

    public static function defaults(int $type): array
    {
        return array_merge(self::operatorDefaults($type), self::scoringDefaults($type));
    }

    public static function forType(int $type): array
    {
        $row = static::where('type', $type)->first();
        $defaults = self::defaults($type);

        if (!$row) {
            return self::normalize($defaults);
        }

        $settings = $row->settings ?? [];

        return self::normalize(array_replace_recursive($defaults, $settings));
    }

    /**
     * Normalize legacy scoring_enabled into search_mode and keep them in sync.
     */
    public static function normalize(array $settings): array
    {
        $mode = $settings['search_mode'] ?? null;
        $valid = [self::MODE_HYBRID, self::MODE_SCORING_ONLY, self::MODE_OPERATORS_ONLY];

        if (!in_array($mode, $valid, true)) {
            $mode = !empty($settings['scoring_enabled']) || !array_key_exists('scoring_enabled', $settings)
                ? self::MODE_HYBRID
                : self::MODE_OPERATORS_ONLY;
        }

        $settings['search_mode'] = $mode;
        $settings['scoring_enabled'] = $mode !== self::MODE_OPERATORS_ONLY;

        return $settings;
    }

    public static function resolveMode(array $settings): string
    {
        return self::normalize($settings)['search_mode'];
    }
}
