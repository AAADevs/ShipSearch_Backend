<?php

namespace App\Services\Search;

use Illuminate\Support\Collection;

class SearchResultRanker
{
    /**
     * Score SQL candidate pools and re-bucket into exact/similar by score thresholds.
     *
     * Modes (from settings.search_mode):
     * - operators_only: return SQL buckets unchanged (no scores)
     * - hybrid / scoring_only: score candidates and re-bucket by thresholds
     *
     * @param  Collection|array  $exactCandidates
     * @param  Collection|array  $similarCandidates
     * @param  callable(mixed, array): array  $scoreFn  fn($listing, $settings) => ['score'=>float,'factors'=>array]
     */
    public static function rank(
        $exactCandidates,
        $similarCandidates,
        array $settings,
        callable $scoreFn
    ): array {
        $exactList = collect($exactCandidates);
        $similarList = collect($similarCandidates);
        $mode = \App\Models\SearchSettings::resolveMode($settings);

        if ($mode === \App\Models\SearchSettings::MODE_OPERATORS_ONLY) {
            return [
                'exact' => $exactList->values()->all(),
                'similar' => $similarList->values()->all(),
            ];
        }

        $byId = [];
        foreach ($exactList->concat($similarList) as $listing) {
            $id = $listing->id ?? null;
            if ($id === null) {
                continue;
            }
            $byId[$id] = $listing;
        }

        $exactMin = (float) ($settings['exact_min_score'] ?? 80);
        $similarMin = (float) ($settings['similar_min_score'] ?? 40);
        $requireTypeCompat = !empty($settings['rules']['require_type_compatibility']);

        $exact = [];
        $similar = [];

        foreach ($byId as $listing) {
            $scored = $scoreFn($listing, $settings);
            $score = (float) ($scored['score'] ?? 0);
            $factors = $scored['factors'] ?? [];

            if ($requireTypeCompat && self::typeFactor($factors) <= 0) {
                continue;
            }

            $listing->setAttribute('match_score', $score);
            $listing->setAttribute('factor_breakdown', $factors);
            $listing->setAttribute('compatibility_metrics', self::compatibilityMetrics($factors));
            $listing->setAttribute('match_tier', self::tier($score, $exactMin, $similarMin));

            if ($score >= $exactMin) {
                $exact[] = $listing;
            } elseif ($score >= $similarMin) {
                $similar[] = $listing;
            }
        }

        usort($exact, fn ($a, $b) => ($b->match_score <=> $a->match_score));
        usort($similar, fn ($a, $b) => ($b->match_score <=> $a->match_score));

        return [
            'exact' => $exact,
            'similar' => $similar,
        ];
    }

    private static function tier(float $score, float $exactMin, float $similarMin): string
    {
        if ($score >= $exactMin) {
            return 'exact';
        }
        if ($score >= $similarMin) {
            return 'similar';
        }

        return 'possible';
    }

    private static function typeFactor(array $factors): float
    {
        foreach (['cargo_type', 'vessel_type'] as $key) {
            if (array_key_exists($key, $factors)) {
                return (float) $factors[$key];
            }
        }

        return 1.0;
    }

    /**
     * Human-friendly compatibility slice of the factor breakdown (0–100).
     *
     * @return array<string, float>
     */
    private static function compatibilityMetrics(array $factors): array
    {
        $metrics = [];
        foreach ($factors as $key => $value) {
            $metrics[$key] = round(((float) $value) * 100, 2);
        }

        return $metrics;
    }
}
