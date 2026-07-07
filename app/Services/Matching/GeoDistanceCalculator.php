<?php

namespace App\Services\Matching;

class GeoDistanceCalculator
{
  private const EARTH_RADIUS_NM = 3440.065;

  public static function nauticalMiles(?float $lat1, ?float $lon1, ?float $lat2, ?float $lon2): ?float
  {
    if ($lat1 === null || $lon1 === null || $lat2 === null || $lon2 === null) {
      return null;
    }

    $lat1Rad = deg2rad($lat1);
    $lat2Rad = deg2rad($lat2);
    $deltaLat = deg2rad($lat2 - $lat1);
    $deltaLon = deg2rad($lon2 - $lon1);

    $a = sin($deltaLat / 2) ** 2
      + cos($lat1Rad) * cos($lat2Rad) * sin($deltaLon / 2) ** 2;
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return self::EARTH_RADIUS_NM * $c;
  }

  /**
   * Minimum distance between any port in set A and any port in set B.
   *
   * @param  array<int, array{lat: float|null, lng: float|null}>  $portsA
   * @param  array<int, array{lat: float|null, lng: float|null}>  $portsB
   */
  public static function minPortDistanceNm(array $portsA, array $portsB): ?float
  {
    $min = null;

    foreach ($portsA as $portA) {
      foreach ($portsB as $portB) {
        $distance = self::nauticalMiles(
          $portA['lat'] ?? null,
          $portA['lng'] ?? null,
          $portB['lat'] ?? null,
          $portB['lng'] ?? null
        );

        if ($distance === null) {
          continue;
        }

        if ($min === null || $distance < $min) {
          $min = $distance;
        }
      }
    }

    return $min;
  }

  public static function distanceScore(?float $distanceNm, float $maxDistanceNm): float
  {
    if ($distanceNm === null || $maxDistanceNm <= 0) {
      return 0.0;
    }

    if ($distanceNm <= 0) {
      return 1.0;
    }

    if ($distanceNm >= $maxDistanceNm) {
      return 0.0;
    }

    return 1.0 - ($distanceNm / $maxDistanceNm);
  }
}
