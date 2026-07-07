<?php

namespace App\Console\Commands;

use App\Models\Port;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SyncPortCoordinatesCommand extends Command
{
  protected $signature = 'ports:sync-coordinates {--path= : Path to ports.geojson}';

  protected $description = 'Sync port latitude/longitude from ports.geojson';

  public function handle(): int
  {
    $path = $this->option('path') ?: database_path('data/ports.geojson');

    if (!File::exists($path)) {
      $this->error("GeoJSON file not found: {$path}");

      return self::FAILURE;
    }

    $json = json_decode(File::get($path), true);
    if (!is_array($json) || empty($json['features'])) {
      $this->error('Invalid GeoJSON structure.');

      return self::FAILURE;
    }

    $updated = 0;
    $skipped = 0;

    foreach ($json['features'] as $feature) {
      $portId = (int) ($feature['properties']['id'] ?? 0);
      $coords = $feature['geometry']['coordinates'] ?? null;

      if ($portId <= 0 || !is_array($coords) || count($coords) < 2) {
        $skipped++;
        continue;
      }

      // GeoJSON stores [longitude, latitude]
      $longitude = (float) $coords[0];
      $latitude = (float) $coords[1];

      $affected = Port::where('id', $portId)->update([
        'latitude' => $latitude,
        'longitude' => $longitude,
      ]);

      if ($affected) {
        $updated++;
      } else {
        $skipped++;
      }
    }

    $this->info("Port coordinates synced. Updated: {$updated}, Skipped: {$skipped}.");

    return self::SUCCESS;
  }
}
