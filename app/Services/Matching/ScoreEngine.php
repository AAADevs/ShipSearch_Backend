<?php

namespace App\Services\Matching;

use App\Models\CargoVesselTypeCompat;
use App\Models\Port;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class ScoreEngine
{
  /** @var array<int, array<int, float>>|null */
  private static ?array $compatCache = null;

  /** @var array<int, array{lat: float|null, lng: float|null}>|null */
  private static ?array $portCoordCache = null;

  public static function score(Cargo $cargo, VesselCharter $vessel, array $settings): array
  {
    $weights = $settings['weights'] ?? [];
    $tolerances = $settings['tolerances'] ?? [];
    $rules = $settings['rules'] ?? [];

    $cargoLoadPorts = IdSetHelper::parse($cargo->loading_port_ids);
    $vesselOpenPorts = IdSetHelper::parse($vessel->loading_ports_ids);
    $cargoDischargePorts = IdSetHelper::parse($cargo->discharge_port_ids);
    $vesselDischargePorts = IdSetHelper::parse($vessel->discharge_ports_ids);

    $factors = [
      'load_port' => IdSetHelper::jaccard($cargoLoadPorts, $vesselOpenPorts),
      'discharge_port' => IdSetHelper::jaccard($cargoDischargePorts, $vesselDischargePorts),
      'load_country' => IdSetHelper::jaccard(
        IdSetHelper::parse($cargo->loading_country_ids),
        IdSetHelper::parse($vessel->loading_country_ids)
      ),
      'discharge_country' => IdSetHelper::jaccard(
        IdSetHelper::parse($cargo->discharge_country_ids),
        IdSetHelper::parse($vessel->discharge_country_ids)
      ),
      'load_region' => IdSetHelper::jaccard(
        IdSetHelper::parse($cargo->loading_region_ids),
        IdSetHelper::parse($vessel->loading_region_ids)
      ),
      'discharge_region' => IdSetHelper::jaccard(
        IdSetHelper::parse($cargo->discharge_region_ids),
        IdSetHelper::parse($vessel->discharge_region_ids)
      ),
      'laycan' => self::laycanScore($cargo, $vessel, (int) ($tolerances['laycan_slack_days'] ?? 7)),
      'dwt_quantity' => self::dwtQuantityScore($cargo, $vessel, $tolerances),
      'cargo_vessel_type' => self::typeCompatibilityScore($cargo, $vessel),
      'charter_type' => self::charterTypeScore($vessel),
      'distance' => self::distanceScore($cargoLoadPorts, $vesselOpenPorts, (float) ($tolerances['max_distance_nm'] ?? 500)),
    ];

    if (!empty($rules['require_type_compatibility']) && $factors['cargo_vessel_type'] <= 0) {
      return [
        'score' => 0.0,
        'factors' => $factors,
        'excluded' => 'type_incompatible',
      ];
    }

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
      'excluded' => null,
    ];
  }

  private static function laycanScore(Cargo $cargo, VesselCharter $vessel, int $slackDays): float
  {
    try {
      $cargoFrom = Carbon::parse($cargo->laycan_date_from)->startOfDay();
      $cargoTo = Carbon::parse($cargo->laycan_date_to)->endOfDay();
      $vesselFrom = Carbon::parse($vessel->laycan_date_from)->startOfDay();
      $vesselTo = $vessel->laycan_date_to
        ? Carbon::parse($vessel->laycan_date_to)->endOfDay()
        : $vesselFrom->copy()->addDays(30)->endOfDay();

      $overlapStart = $cargoFrom->greaterThan($vesselFrom) ? $cargoFrom : $vesselFrom;
      $overlapEnd = $cargoTo->lessThan($vesselTo) ? $cargoTo : $vesselTo;

      if ($overlapEnd->greaterThanOrEqualTo($overlapStart)) {
        return 1.0;
      }

      if ($cargoTo->lessThan($vesselFrom)) {
        $gapDays = (int) $cargoTo->diffInDays($vesselFrom);
      } elseif ($vesselTo->lessThan($cargoFrom)) {
        $gapDays = (int) $vesselTo->diffInDays($cargoFrom);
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

  private static function dwtQuantityScore(Cargo $cargo, VesselCharter $vessel, array $tolerances): float
  {
    $quantity = (float) ($cargo->quantity ?? 0);
    $dwt = (float) ($vessel->dwt ?? 0);

    if ($quantity <= 0 || $dwt <= 0) {
      return 0.5;
    }

    $overTolerancePct = (float) ($tolerances['dwt_over_tolerance_pct'] ?? 15);
    $minUtilPct = (float) ($tolerances['dwt_min_utilisation_pct'] ?? 50);
    $maxAllowed = $dwt * (1 + ($overTolerancePct / 100));

    if ($quantity > $maxAllowed) {
      return 0.0;
    }

    $utilisation = $quantity / $dwt;

    if ($utilisation >= ($minUtilPct / 100)) {
      return min(1.0, 0.7 + ($utilisation * 0.3));
    }

    return max(0.2, $utilisation / ($minUtilPct / 100));
  }

  private static function typeCompatibilityScore(Cargo $cargo, VesselCharter $vessel): float
  {
    $cargoTypes = IdSetHelper::parse($cargo->cargo_type_id);
    $vesselTypes = IdSetHelper::parse($vessel->vessel_type_id);

    if (empty($cargoTypes) || empty($vesselTypes)) {
      return 0.5;
    }

    $compat = self::compatMatrix();
    $best = 0.0;

    foreach ($cargoTypes as $cargoTypeId) {
      foreach ($vesselTypes as $vesselTypeId) {
        $score = $compat[$cargoTypeId][$vesselTypeId] ?? 0.0;
        if ($score > $best) {
          $best = $score;
        }
      }
    }

    return $best;
  }

  private static function charterTypeScore(VesselCharter $vessel): float
  {
    $types = IdSetHelper::parse($vessel->charter_type_id);
    if (empty($types)) {
      return 0.5;
    }

    // Voyage (4) and COA (2) are most cargo-relevant.
    $scores = [4 => 1.0, 2 => 0.9, 3 => 0.7, 1 => 0.5];
    $best = 0.0;
    foreach ($types as $typeId) {
      $best = max($best, $scores[$typeId] ?? 0.4);
    }

    return $best;
  }

  /**
   * @param  array<int>  $cargoPortIds
   * @param  array<int>  $vesselPortIds
   */
  private static function distanceScore(array $cargoPortIds, array $vesselPortIds, float $maxDistanceNm): float
  {
    if (empty($cargoPortIds) || empty($vesselPortIds)) {
      return 0.0;
    }

    $coords = self::portCoordinates();
    $cargoPorts = array_intersect_key($coords, array_flip($cargoPortIds));
    $vesselPorts = array_intersect_key($coords, array_flip($vesselPortIds));

    if (empty($cargoPorts) || empty($vesselPorts)) {
      return 0.0;
    }

    $distance = GeoDistanceCalculator::minPortDistanceNm(array_values($cargoPorts), array_values($vesselPorts));

    return GeoDistanceCalculator::distanceScore($distance, $maxDistanceNm);
  }

  /** @return array<int, array<int, float>> */
  private static function compatMatrix(): array
  {
    if (self::$compatCache !== null) {
      return self::$compatCache;
    }

    self::$compatCache = Cache::remember('cargo_vessel_type_compat_matrix', 3600, function () {
      $matrix = [];
      foreach (CargoVesselTypeCompat::all() as $row) {
        $matrix[$row->cargo_type_id][$row->vessel_type_id] = (float) $row->score;
      }

      return $matrix;
    });

    return self::$compatCache;
  }

  public static function clearCompatCache(): void
  {
    self::$compatCache = null;
    Cache::forget('cargo_vessel_type_compat_matrix');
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

  public static function clearPortCoordCache(): void
  {
    self::$portCoordCache = null;
    Cache::forget('port_coordinates_map');
  }
}
