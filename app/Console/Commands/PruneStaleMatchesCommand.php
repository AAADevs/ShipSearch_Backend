<?php

namespace App\Console\Commands;

use App\Models\CargoVesselMatch;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use Illuminate\Console\Command;

class PruneStaleMatchesCommand extends Command
{
  protected $signature = 'matches:prune-stale';

  protected $description = 'Remove expired match cache rows and listings with passed laycan';

  public function handle(): int
  {
    $deleted = CargoVesselMatch::where('computed_at', '<', now()->subDays(7))->delete();
    $this->info("Deleted {$deleted} stale match cache rows.");

    $expiredCargoIds = Cargo::where('laycan_date_to', '<', now()->subDay())->pluck('cargo_id');
    if ($expiredCargoIds->isNotEmpty()) {
      $cargoMatches = CargoVesselMatch::whereIn('cargo_id', $expiredCargoIds)->delete();
      $this->info("Deleted {$cargoMatches} matches for expired cargos.");
    }

    $expiredVesselIds = VesselCharter::where('laycan_date_to', '<', now()->subDay())->pluck('vessel_id');
    if ($expiredVesselIds->isNotEmpty()) {
      $vesselMatches = CargoVesselMatch::whereIn('vessel_id', $expiredVesselIds)->delete();
      $this->info("Deleted {$vesselMatches} matches for expired vessels.");
    }

    return self::SUCCESS;
  }
}
