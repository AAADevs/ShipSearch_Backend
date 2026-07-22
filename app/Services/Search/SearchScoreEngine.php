<?php

namespace App\Services\Search;

use App\Models\Port;
use App\Models\SearchTypeCompat;
use App\Services\Matching\GeoDistanceCalculator;
use App\Services\Matching\IdSetHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class SearchScoreEngine
{
    /** @var array<int, array{lat: float|null, lng: float|null}>|null */
    private static ?array $portCoordCache = null;

    /**
     * Score a cargo listing against a cargo saved-search entry.
     */
    public static function scoreCargo($search, $listing, array $settings): array
    {
        $weights = $settings['weights'] ?? [];
        $tolerances = $settings['tolerances'] ?? [];

        $searchLoadPorts = IdSetHelper::parse($search->loading_ports_ids ?? null);
        $listingLoadPorts = IdSetHelper::parse($listing->loading_port_ids ?? null);
        $searchDischargePorts = IdSetHelper::parse($search->discharge_ports_ids ?? null);
        $listingDischargePorts = IdSetHelper::parse($listing->discharge_port_ids ?? null);

        $factors = [
            'cargo_type' => self::typeCompatibilityScore(
                IdSetHelper::parse($search->cargo_type_id ?? null),
                IdSetHelper::parse($listing->cargo_type_id ?? null),
                'cargo',
                $settings
            ),
            'load_port' => IdSetHelper::jaccard($searchLoadPorts, $listingLoadPorts),
            'discharge_port' => IdSetHelper::jaccard($searchDischargePorts, $listingDischargePorts),
            'load_country' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->loading_country_ids ?? null),
                IdSetHelper::parse($listing->loading_country_ids ?? null)
            ),
            'discharge_country' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->discharge_country_ids ?? null),
                IdSetHelper::parse($listing->discharge_country_ids ?? null)
            ),
            'load_region' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->loading_region_ids ?? null),
                IdSetHelper::parse($listing->loading_region_ids ?? null)
            ),
            'discharge_region' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->discharge_region_ids ?? null),
                IdSetHelper::parse($listing->discharge_region_ids ?? null)
            ),
            'laycan' => self::laycanScore(
                $search->laycan_date_from ?? null,
                $search->laycan_date_to ?? null,
                $listing->laycan_date_from ?? null,
                $listing->laycan_date_to ?? null,
                (int) ($tolerances['laycan_slack_days'] ?? 7)
            ),
            'distance' => self::distanceScore(
                $searchLoadPorts,
                $listingLoadPorts,
                (float) ($tolerances['max_distance_nm'] ?? 500)
            ),
        ];

        return self::finalize($factors, $weights);
    }

    /**
     * Score a vessel charter listing against a vessel saved-search entry.
     */
    public static function scoreVessel($search, $listing, array $settings): array
    {
        $weights = $settings['weights'] ?? [];
        $tolerances = $settings['tolerances'] ?? [];

        $searchLoadPorts = IdSetHelper::parse($search->loading_ports_ids ?? null);
        $listingLoadPorts = IdSetHelper::parse($listing->loading_ports_ids ?? null);
        $searchDischargePorts = IdSetHelper::parse($search->discharge_ports_ids ?? null);
        $listingDischargePorts = IdSetHelper::parse($listing->discharge_ports_ids ?? null);

        $factors = [
            'vessel_type' => self::typeCompatibilityScore(
                IdSetHelper::parse($search->vessel_type_id ?? null),
                IdSetHelper::parse($listing->vessel_type_id ?? null),
                'vessel',
                $settings
            ),
            'charter_type' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->charter_type_id ?? null),
                IdSetHelper::parse($listing->charter_type_id ?? null)
            ),
            'load_port' => IdSetHelper::jaccard($searchLoadPorts, $listingLoadPorts),
            'discharge_port' => IdSetHelper::jaccard($searchDischargePorts, $listingDischargePorts),
            'load_country' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->loading_country_ids ?? null),
                IdSetHelper::parse($listing->loading_country_ids ?? null)
            ),
            'discharge_country' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->discharge_country_ids ?? null),
                IdSetHelper::parse($listing->discharge_country_ids ?? null)
            ),
            'load_region' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->loading_region_ids ?? null),
                IdSetHelper::parse($listing->loading_region_ids ?? null)
            ),
            'discharge_region' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->discharge_region_ids ?? null),
                IdSetHelper::parse($listing->discharge_region_ids ?? null)
            ),
            'laycan' => self::laycanScore(
                $search->laycan_date_from ?? null,
                $search->laycan_date_to ?? null,
                $listing->laycan_date_from ?? null,
                $listing->laycan_date_to ?? null,
                (int) ($tolerances['laycan_slack_days'] ?? 7)
            ),
            'dwt' => self::dwtRangeScore(
                $search->dwt_from ?? null,
                $search->dwt_to ?? null,
                $listing->dwt ?? null,
                (float) ($tolerances['dwt_over_tolerance_pct'] ?? 15)
            ),
            'distance' => self::distanceScore(
                $searchLoadPorts,
                $listingLoadPorts,
                (float) ($tolerances['max_distance_nm'] ?? 500)
            ),
        ];

        return self::finalize($factors, $weights);
    }

    /**
     * Score a sales/purchase listing against a sales saved-search entry.
     */
    public static function scoreSales($search, $listing, array $settings): array
    {
        $weights = $settings['weights'] ?? [];
        $tolerances = $settings['tolerances'] ?? [];

        $searchPorts = IdSetHelper::parse($search->ports_ids ?? null);
        $listingPorts = IdSetHelper::parse($listing->port_id ?? null);

        $factors = [
            'vessel_type' => self::typeCompatibilityScore(
                IdSetHelper::parse($search->vessel_type_id ?? null),
                IdSetHelper::parse($listing->vessel_type_id ?? null),
                'vessel',
                $settings
            ),
            'port' => IdSetHelper::jaccard($searchPorts, $listingPorts),
            'country' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->country_ids ?? null),
                IdSetHelper::parse($listing->country_id ?? null)
            ),
            'region' => IdSetHelper::jaccard(
                IdSetHelper::parse($search->region_ids ?? null),
                IdSetHelper::parse($listing->region_id ?? null)
            ),
            'dwt' => self::dwtRangeScore(
                $search->dwt_from ?? null,
                $search->dwt_to ?? null,
                $listing->dwt ?? null,
                (float) ($tolerances['dwt_over_tolerance_pct'] ?? 15)
            ),
            'date_available' => self::dateEqualityScore(
                $search->date_available ?? null,
                $listing->date_available ?? null,
                (int) ($tolerances['laycan_slack_days'] ?? 7)
            ),
            'last_operation_date' => self::dateEqualityScore(
                $search->last_operation_date ?? $search->last_date_of_operation ?? null,
                $listing->last_date_of_operation ?? $listing->last_operation_date ?? null,
                (int) ($tolerances['laycan_slack_days'] ?? 7)
            ),
            'light_weight' => self::numericClosenessScore(
                $search->light_weight ?? null,
                $listing->light_weight ?? null
            ),
            'distance' => self::distanceScore(
                $searchPorts,
                $listingPorts,
                (float) ($tolerances['max_distance_nm'] ?? 500)
            ),
        ];

        return self::finalize($factors, $weights);
    }

    /**
     * Type score: Jaccard overlap, optionally boosted by search_type_compat matrix.
     *
     * @param  array<int>  $searchTypes
     * @param  array<int>  $listingTypes
     */
    private static function typeCompatibilityScore(
        array $searchTypes,
        array $listingTypes,
        string $kind,
        array $settings
    ): float {
        $jaccard = IdSetHelper::jaccard($searchTypes, $listingTypes);

        if (empty($settings['rules']['use_type_compatibility'])) {
            return $jaccard;
        }

        $matrixScore = SearchTypeCompat::bestScore($kind, $searchTypes, $listingTypes);

        return max($jaccard, $matrixScore);
    }

    private static function finalize(array $factors, array $weights): array
    {
        $totalWeight = 0.0;
        $weightedSum = 0.0;

        foreach ($factors as $key => $factorScore) {
            $weight = (float) ($weights[$key] ?? 0);
            if ($weight <= 0) {
                continue;
            }
            $totalWeight += $weight;
            $weightedSum += $weight * $factorScore;
        }

        $score = $totalWeight > 0 ? round(($weightedSum / $totalWeight) * 100, 2) : 0.0;

        return [
            'score' => $score,
            'factors' => $factors,
        ];
    }

    private static function laycanScore($searchFrom, $searchTo, $listingFrom, $listingTo, int $slackDays): float
    {
        if (empty($searchFrom) && empty($searchTo)) {
            return 0.5;
        }
        if (empty($listingFrom) && empty($listingTo)) {
            return 0.0;
        }

        try {
            $sFrom = Carbon::parse($searchFrom ?: $searchTo)->startOfDay();
            $sTo = Carbon::parse(!empty($searchTo) && $searchTo !== '0' ? $searchTo : $searchFrom)->endOfDay();
            $lFrom = Carbon::parse($listingFrom ?: $listingTo)->startOfDay();
            $lTo = !empty($listingTo) && $listingTo !== '0'
                ? Carbon::parse($listingTo)->endOfDay()
                : $lFrom->copy()->addDays(30)->endOfDay();

            $overlapStart = $sFrom->greaterThan($lFrom) ? $sFrom : $lFrom;
            $overlapEnd = $sTo->lessThan($lTo) ? $sTo : $lTo;

            if ($overlapEnd->greaterThanOrEqualTo($overlapStart)) {
                return 1.0;
            }

            if ($sTo->lessThan($lFrom)) {
                $gapDays = (int) $sTo->diffInDays($lFrom);
            } elseif ($lTo->lessThan($sFrom)) {
                $gapDays = (int) $lTo->diffInDays($sFrom);
            } else {
                $gapDays = 0;
            }

            if ($slackDays <= 0 || $gapDays >= $slackDays) {
                return 0.0;
            }

            return 1.0 - ($gapDays / $slackDays) * 0.5;
        } catch (\Throwable) {
            return 0.0;
        }
    }

    private static function dwtRangeScore($from, $to, $value, float $overTolerancePct): float
    {
        $from = is_numeric($from) ? (float) $from : null;
        $to = is_numeric($to) ? (float) $to : null;
        $value = is_numeric($value) ? (float) $value : null;

        if ($value === null || ($from === null && $to === null)) {
            return 0.5;
        }

        $min = $from ?? 0;
        $max = $to ?? ($from * (1 + $overTolerancePct / 100));

        if ($value >= $min && $value <= $max) {
            return 1.0;
        }

        $allowedMax = $max * (1 + $overTolerancePct / 100);
        $allowedMin = max(0, $min * (1 - $overTolerancePct / 100));

        if ($value > $max && $value <= $allowedMax) {
            return 0.5;
        }
        if ($value < $min && $value >= $allowedMin) {
            return 0.5;
        }

        return 0.0;
    }

    private static function dateEqualityScore($searchDate, $listingDate, int $slackDays): float
    {
        if (empty($searchDate) || $searchDate === '0') {
            return 0.5;
        }
        if (empty($listingDate) || $listingDate === '0') {
            return 0.0;
        }

        try {
            $a = Carbon::parse($searchDate)->startOfDay();
            $b = Carbon::parse($listingDate)->startOfDay();
            $gap = abs((int) $a->diffInDays($b));

            if ($gap === 0) {
                return 1.0;
            }
            if ($slackDays <= 0 || $gap >= $slackDays) {
                return 0.0;
            }

            return 1.0 - ($gap / $slackDays) * 0.5;
        } catch (\Throwable) {
            return 0.0;
        }
    }

    private static function numericClosenessScore($searchValue, $listingValue): float
    {
        if (!is_numeric($searchValue)) {
            return 0.5;
        }
        if (!is_numeric($listingValue)) {
            return 0.0;
        }

        $a = (float) $searchValue;
        $b = (float) $listingValue;
        if ($a == 0.0 && $b == 0.0) {
            return 1.0;
        }

        $diff = abs($a - $b);
        $base = max(abs($a), abs($b), 1);

        return max(0.0, 1.0 - ($diff / $base));
    }

    /**
     * @param  array<int>  $portsA
     * @param  array<int>  $portsB
     */
    private static function distanceScore(array $portsA, array $portsB, float $maxDistanceNm): float
    {
        if (empty($portsA) || empty($portsB)) {
            return 0.0;
        }

        $coords = self::portCoordinates();
        $a = array_intersect_key($coords, array_flip($portsA));
        $b = array_intersect_key($coords, array_flip($portsB));

        if (empty($a) || empty($b)) {
            return 0.0;
        }

        $distance = GeoDistanceCalculator::minPortDistanceNm(array_values($a), array_values($b));

        return GeoDistanceCalculator::distanceScore($distance, $maxDistanceNm);
    }

    /** @return array<int, array{lat: float|null, lng: float|null}> */
    private static function portCoordinates(): array
    {
        if (self::$portCoordCache !== null) {
            return self::$portCoordCache;
        }

        self::$portCoordCache = Cache::remember('port_coordinates_map', 3600, function () {
            $map = [];
            Port::whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->select(['id', 'latitude', 'longitude'])
                ->chunkById(500, function ($ports) use (&$map) {
                    foreach ($ports as $port) {
                        $map[$port->id] = [
                            'lat' => $port->latitude !== null ? (float) $port->latitude : null,
                            'lng' => $port->longitude !== null ? (float) $port->longitude : null,
                        ];
                    }
                });

            return $map;
        });

        return self::$portCoordCache;
    }
}
