<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
  public function up(): void
  {
    $path = database_path('data/ports.geojson');

    if (!File::exists($path)) {
      return;
    }

    $json = json_decode(File::get($path), true);
    if (!is_array($json) || empty($json['features'])) {
      return;
    }

    foreach ($json['features'] as $feature) {
      $portId = (int) ($feature['properties']['id'] ?? 0);
      $coords = $feature['geometry']['coordinates'] ?? null;

      if ($portId <= 0 || !is_array($coords) || count($coords) < 2) {
        continue;
      }

      DB::table('ports')
        ->where('id', $portId)
        ->update([
          'longitude' => (float) $coords[0],
          'latitude' => (float) $coords[1],
          'updated_at' => now(),
        ]);
    }
  }

  public function down(): void
  {
    DB::table('ports')->update([
      'latitude' => null,
      'longitude' => null,
    ]);
  }
};
