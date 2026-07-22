<?php

namespace Tests\Unit\Search;

use App\Models\SearchSettings;
use App\Models\SearchTypeCompat;
use App\Services\Search\SearchResultRanker;
use PHPUnit\Framework\TestCase;

/**
 * Minimal listing stub with Eloquent-like setAttribute used by the ranker.
 */
#[\AllowDynamicProperties]
class RankerListingStub
{
    public $id;
    public $match_score;
    public $match_tier;
    public $factor_breakdown;
    public $compatibility_metrics;

    public function __construct(int $id)
    {
        $this->id = $id;
    }

    public function setAttribute(string $key, $value): void
    {
        $this->{$key} = $value;
    }
}

class SearchResultRankerTest extends TestCase
{
    use SearchScoringTestHelpers;

    private function stub(int $id): RankerListingStub
    {
        return new RankerListingStub($id);
    }

    public function test_operators_only_returns_sql_buckets_without_scores(): void
    {
        $exact = [$this->stub(1), $this->stub(2)];
        $similar = [$this->stub(3)];

        $ranked = SearchResultRanker::rank(
            $exact,
            $similar,
            ['search_mode' => SearchSettings::MODE_OPERATORS_ONLY],
            fn () => ['score' => 99, 'factors' => []]
        );

        $this->assertCount(2, $ranked['exact']);
        $this->assertCount(1, $ranked['similar']);
        $this->assertFalse(isset($ranked['exact'][0]->match_score));
    }

    public function test_hybrid_rebuckets_by_score_thresholds(): void
    {
        $a = $this->stub(1);
        $b = $this->stub(2);
        $c = $this->stub(3);

        $scores = [1 => 90, 2 => 55, 3 => 10];

        $ranked = SearchResultRanker::rank(
            [$a],
            [$b, $c],
            [
                'search_mode' => SearchSettings::MODE_HYBRID,
                'exact_min_score' => 80,
                'similar_min_score' => 40,
                'rules' => ['require_type_compatibility' => false],
            ],
            fn ($listing) => [
                'score' => $scores[$listing->id],
                'factors' => ['cargo_type' => 1.0, 'load_port' => 0.5],
            ]
        );

        $this->assertCount(1, $ranked['exact']);
        $this->assertSame(1, $ranked['exact'][0]->id);
        $this->assertSame(90.0, $ranked['exact'][0]->match_score);
        $this->assertSame('exact', $ranked['exact'][0]->match_tier);

        $this->assertCount(1, $ranked['similar']);
        $this->assertSame(2, $ranked['similar'][0]->id);
        $this->assertSame('similar', $ranked['similar'][0]->match_tier);

        $this->assertArrayHasKey('cargo_type', $ranked['exact'][0]->compatibility_metrics);
        $this->assertEqualsWithDelta(100.0, $ranked['exact'][0]->compatibility_metrics['cargo_type'], 0.01);
    }

    public function test_require_type_compatibility_drops_zero_type_factor(): void
    {
        $good = $this->stub(1);
        $bad = $this->stub(2);

        $ranked = SearchResultRanker::rank(
            [$good, $bad],
            [],
            [
                'search_mode' => SearchSettings::MODE_HYBRID,
                'exact_min_score' => 50,
                'similar_min_score' => 20,
                'rules' => ['require_type_compatibility' => true],
            ],
            function ($listing) {
                if ($listing->id === 1) {
                    return ['score' => 80, 'factors' => ['cargo_type' => 1.0]];
                }

                return ['score' => 80, 'factors' => ['cargo_type' => 0.0]];
            }
        );

        $this->assertCount(1, $ranked['exact']);
        $this->assertSame(1, $ranked['exact'][0]->id);
        $this->assertCount(0, $ranked['similar']);
    }

    public function test_scoring_only_mode_still_scores_and_sorts(): void
    {
        $low = $this->stub(1);
        $high = $this->stub(2);

        $ranked = SearchResultRanker::rank(
            [],
            [$low, $high],
            [
                'search_mode' => SearchSettings::MODE_SCORING_ONLY,
                'exact_min_score' => 80,
                'similar_min_score' => 40,
            ],
            fn ($listing) => [
                'score' => $listing->id === 2 ? 95 : 60,
                'factors' => ['vessel_type' => 1.0],
            ]
        );

        $this->assertCount(1, $ranked['exact']);
        $this->assertSame(2, $ranked['exact'][0]->id);
        $this->assertCount(1, $ranked['similar']);
        $this->assertSame(1, $ranked['similar'][0]->id);
    }

    public function test_search_type_compat_best_score_and_expand(): void
    {
        $this->setTypeCompatMatrix('cargo', [
            1 => [1 => 1.0, 2 => 0.7, 3 => 0.1],
            2 => [2 => 1.0],
            3 => [3 => 1.0],
        ]);

        $this->assertEqualsWithDelta(0.7, SearchTypeCompat::bestScore('cargo', [1], [2]), 0.001);
        $this->assertEqualsWithDelta(1.0, SearchTypeCompat::bestScore('cargo', [1], [1]), 0.001);
        $this->assertEqualsWithDelta(0.0, SearchTypeCompat::bestScore('cargo', [1], [99]), 0.001);

        $expanded = SearchTypeCompat::expandIds('cargo', [1], 0.25);
        $this->assertContains(1, $expanded);
        $this->assertContains(2, $expanded);
        $this->assertNotContains(3, $expanded);

        $this->clearTypeCompatMatrix();
    }

    public function test_search_settings_normalize_maps_legacy_scoring_enabled(): void
    {
        $hybrid = SearchSettings::normalize(['scoring_enabled' => true]);
        $this->assertSame(SearchSettings::MODE_HYBRID, $hybrid['search_mode']);

        $ops = SearchSettings::normalize(['scoring_enabled' => false]);
        $this->assertSame(SearchSettings::MODE_OPERATORS_ONLY, $ops['search_mode']);

        $explicit = SearchSettings::normalize(['search_mode' => 'scoring_only', 'scoring_enabled' => false]);
        $this->assertSame(SearchSettings::MODE_SCORING_ONLY, $explicit['search_mode']);
        $this->assertTrue($explicit['scoring_enabled']);
    }
}
