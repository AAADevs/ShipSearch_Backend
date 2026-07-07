<?php

namespace App\Jobs;

use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use App\Services\Matching\MatchingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class RecomputeMatchesForListing implements ShouldQueue
{
  use Queueable;

  public $tries = 3;
  public $timeout = 120;

  public function __construct(
    public string $entityType,
    public string $entityId,
  ) {
  }

  public function handle(MatchingService $matchingService): void
  {
    try {
      if ($this->entityType === 'cargo') {
        $cargo = Cargo::where('cargo_id', $this->entityId)->first();
        if ($cargo) {
          $matchingService->recomputeForCargo($cargo);
        }

        return;
      }

      if ($this->entityType === 'vessel') {
        $vessel = VesselCharter::where('vessel_id', $this->entityId)->first();
        if ($vessel) {
          $matchingService->recomputeForVessel($vessel);
        }
      }
    } catch (Throwable $th) {
      Log::error('RecomputeMatchesForListing failed: ' . $th->getMessage(), [
        'entity_type' => $this->entityType,
        'entity_id' => $this->entityId,
      ]);
      throw $th;
    }
  }
}
