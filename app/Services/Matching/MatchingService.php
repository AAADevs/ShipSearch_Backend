<?php

namespace App\Services\Matching;

use App\Models\CargoVesselMatch;
use App\Models\MatchingSettings;
use App\Models\v1\Cargo;
use App\Models\v1\VesselCharter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class MatchingService
{
  public const DIRECTION_CARGO_TO_VESSEL = 'cargo_to_vessel';
  public const DIRECTION_VESSEL_TO_CARGO = 'vessel_to_cargo';

  public const TYPE_CARGO_TO_VESSEL = 1;
  public const TYPE_VESSEL_TO_CARGO = 2;

  private const CACHE_TTL_SECONDS = 3600;

  public function matchVesselsForCargo(Cargo $cargo, bool $useCache = true): array
  {
    $settings = MatchingSettings::forType(self::TYPE_CARGO_TO_VESSEL);

    if (empty($settings['enabled'])) {
      return [];
    }

    if ($useCache) {
      $cached = $this->getCachedMatches($cargo->cargo_id, null, self::DIRECTION_CARGO_TO_VESSEL, $settings);
      if ($cached !== null) {
        return $cached;
      }
    }

    $results = $this->computeVesselsForCargo($cargo, $settings);
    $this->persistMatches($cargo->cargo_id, $results, self::DIRECTION_CARGO_TO_VESSEL, $settings);

    return $results;
  }

  public function matchCargosForVessel(VesselCharter $vessel, bool $useCache = true): array
  {
    $settings = MatchingSettings::forType(self::TYPE_VESSEL_TO_CARGO);

    if (empty($settings['enabled'])) {
      return [];
    }

    if ($useCache) {
      $cached = $this->getCachedMatches(null, $vessel->vessel_id, self::DIRECTION_VESSEL_TO_CARGO, $settings);
      if ($cached !== null) {
        return $cached;
      }
    }

    $results = $this->computeCargosForVessel($vessel, $settings);
    $this->persistMatches($vessel->vessel_id, $results, self::DIRECTION_VESSEL_TO_CARGO, $settings, true);

    return $results;
  }

  public function recomputeForCargo(Cargo $cargo): void
  {
    CargoVesselMatch::where('cargo_id', $cargo->cargo_id)->delete();
    $this->matchVesselsForCargo($cargo, false);
  }

  public function recomputeForVessel(VesselCharter $vessel): void
  {
    CargoVesselMatch::where('vessel_id', $vessel->vessel_id)->delete();
    $this->matchCargosForVessel($vessel, false);
  }

  public function invalidateAllCaches(): void
  {
    ScoreEngine::clearCompatCache();
    ScoreEngine::clearPortCoordCache();
    Cache::forget('matching_settings_all');
  }

  private function computeVesselsForCargo(Cargo $cargo, array $settings): array
  {
    $candidates = $this->vesselCandidateQuery($cargo, $settings)->get();
    $scored = $this->scoreAndFilter($cargo, $candidates, $settings, 'vessel');

    return array_slice($scored, 0, (int) ($settings['max_results'] ?? 50));
  }

  private function computeCargosForVessel(VesselCharter $vessel, array $settings): array
  {
    $candidates = $this->cargoCandidateQuery($vessel, $settings)->get();
    $scored = $this->scoreAndFilterForVessel($vessel, $candidates, $settings);

    return array_slice($scored, 0, (int) ($settings['max_results'] ?? 50));
  }

  private function vesselCandidateQuery(Cargo $cargo, array $settings): Builder
  {
    $overlap = IdSetHelper::buildOverlapWhere([
      'loading_region_ids' => IdSetHelper::parse($cargo->loading_region_ids),
      'loading_country_ids' => IdSetHelper::parse($cargo->loading_country_ids),
      'loading_ports_ids' => IdSetHelper::parse($cargo->loading_port_ids),
      'discharge_region_ids' => IdSetHelper::parse($cargo->discharge_region_ids),
      'discharge_country_ids' => IdSetHelper::parse($cargo->discharge_country_ids),
      'discharge_ports_ids' => IdSetHelper::parse($cargo->discharge_port_ids),
    ]);

    $query = VesselCharter::with(['company'])
      ->whereRaw($overlap);

    if (!empty($settings['rules']['require_active_laycan'])) {
      $query->where(function (Builder $q) {
        $q->where('laycan_date_to', '>=', now())
          ->orWhere(function (Builder $inner) {
            $inner->where(function (Builder $nullCheck) {
              $nullCheck->whereNull('laycan_date_to')
                ->orWhere('laycan_date_to', 0)
                ->orWhere('laycan_date_to', '');
            })->whereRaw('DATE_ADD(laycan_date_from, INTERVAL 30 DAY) >= ?', [now()]);
          });
      });
    }

    if (!empty($settings['rules']['exclude_same_company']) && $cargo->company_id) {
      $query->where('company_id', '!=', $cargo->company_id);
    }

    return $query;
  }

  private function cargoCandidateQuery(VesselCharter $vessel, array $settings): Builder
  {
    $overlap = IdSetHelper::buildOverlapWhere([
      'loading_region_ids' => IdSetHelper::parse($vessel->loading_region_ids),
      'loading_country_ids' => IdSetHelper::parse($vessel->loading_country_ids),
      'loading_port_ids' => IdSetHelper::parse($vessel->loading_ports_ids),
      'discharge_region_ids' => IdSetHelper::parse($vessel->discharge_region_ids),
      'discharge_country_ids' => IdSetHelper::parse($vessel->discharge_country_ids),
      'discharge_port_ids' => IdSetHelper::parse($vessel->discharge_ports_ids),
    ]);

    $query = Cargo::with(['company'])->whereRaw($overlap);

    if (!empty($settings['rules']['require_active_laycan'])) {
      $query->where('laycan_date_to', '>=', now());
    }

    if (!empty($settings['rules']['exclude_same_company']) && $vessel->company_id) {
      $query->where('company_id', '!=', $vessel->company_id);
    }

    return $query;
  }

  /**
   * @param  Collection<int, VesselCharter>  $candidates
   */
  private function scoreAndFilter(Cargo $cargo, Collection $candidates, array $settings, string $targetKey): array
  {
    $minScore = (float) ($settings['min_score'] ?? 40);
    $results = [];

    foreach ($candidates as $vessel) {
      $scored = ScoreEngine::score($cargo, $vessel, $settings);
      if ($scored['score'] < $minScore || !empty($scored['excluded'])) {
        continue;
      }

      $results[] = [
        'match_score' => $scored['score'],
        'match_tier' => $this->scoreTier($scored['score']),
        'factor_breakdown' => $scored['factors'],
        $targetKey => $vessel,
      ];
    }

    usort($results, fn ($a, $b) => $b['match_score'] <=> $a['match_score']);

    return $results;
  }

  /**
   * @param  Collection<int, Cargo>  $candidates
   */
  private function scoreAndFilterForVessel(VesselCharter $vessel, Collection $candidates, array $settings): array
  {
    $minScore = (float) ($settings['min_score'] ?? 40);
    $results = [];

    foreach ($candidates as $cargo) {
      $scored = ScoreEngine::score($cargo, $vessel, $settings);
      if ($scored['score'] < $minScore || !empty($scored['excluded'])) {
        continue;
      }

      $results[] = [
        'match_score' => $scored['score'],
        'match_tier' => $this->scoreTier($scored['score']),
        'factor_breakdown' => $scored['factors'],
        'cargo' => $cargo,
      ];
    }

    usort($results, fn ($a, $b) => $b['match_score'] <=> $a['match_score']);

    return $results;
  }

  private function scoreTier(float $score): string
  {
    if ($score >= 80) {
      return 'exact';
    }
    if ($score >= 50) {
      return 'similar';
    }

    return 'possible';
  }

  private function getCachedMatches(?string $cargoId, ?string $vesselId, string $direction, array $settings): ?array
  {
    $version = (int) ($settings['config_version'] ?? 1);
    $query = CargoVesselMatch::query()->where('direction', $direction);

    if ($cargoId) {
      $query->where('cargo_id', $cargoId);
    }
    if ($vesselId) {
      $query->where('vessel_id', $vesselId);
    }

    $rows = $query->where('settings_version', $version)
      ->where('computed_at', '>=', Carbon::now()->subSeconds(self::CACHE_TTL_SECONDS))
      ->orderByDesc('score')
      ->get();

    if ($rows->isEmpty()) {
      return null;
    }

    $targetIds = $direction === self::DIRECTION_CARGO_TO_VESSEL
      ? $rows->pluck('vessel_id')->all()
      : $rows->pluck('cargo_id')->all();

    if ($direction === self::DIRECTION_CARGO_TO_VESSEL) {
      $targets = VesselCharter::with(['company'])->whereIn('vessel_id', $targetIds)->get()->keyBy('vessel_id');
      $targetKey = 'vessel';
    } else {
      $targets = Cargo::with(['company'])->whereIn('cargo_id', $targetIds)->get()->keyBy('cargo_id');
      $targetKey = 'cargo';
    }

    $results = [];
    foreach ($rows as $row) {
      $targetId = $direction === self::DIRECTION_CARGO_TO_VESSEL ? $row->vessel_id : $row->cargo_id;
      $target = $targets->get($targetId);
      if (!$target) {
        continue;
      }

      $results[] = [
        'match_score' => (float) $row->score,
        'match_tier' => $this->scoreTier((float) $row->score),
        'factor_breakdown' => $row->factor_breakdown ?? [],
        $targetKey => $target,
      ];
    }

    return $results;
  }

  private function persistMatches(string $sourceId, array $results, string $direction, array $settings, bool $sourceIsVessel = false): void
  {
    $version = (int) ($settings['config_version'] ?? 1);
    $now = now();

    if ($sourceIsVessel) {
      CargoVesselMatch::where('vessel_id', $sourceId)->where('direction', $direction)->delete();
    } else {
      CargoVesselMatch::where('cargo_id', $sourceId)->where('direction', $direction)->delete();
    }

    foreach ($results as $result) {
      $cargoId = $sourceIsVessel ? $result['cargo']->cargo_id : $sourceId;
      $vesselId = $sourceIsVessel ? $sourceId : $result['vessel']->vessel_id;

      CargoVesselMatch::create([
        'cargo_id' => $cargoId,
        'vessel_id' => $vesselId,
        'direction' => $direction,
        'score' => $result['match_score'],
        'factor_breakdown' => $result['factor_breakdown'],
        'settings_version' => $version,
        'computed_at' => $now,
      ]);
    }
  }
}
