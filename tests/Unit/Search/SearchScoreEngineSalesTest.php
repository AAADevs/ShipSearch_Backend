<?php

namespace Tests\Unit\Search;

use App\Services\Search\SearchScoreEngine;
use PHPUnit\Framework\TestCase;

class SearchScoreEngineSalesTest extends TestCase
{
    use SearchScoringTestHelpers;

    private object $search;

    protected function setUp(): void
    {
        parent::setUp();
        $this->clearPortCoordCache();
        $this->clearTypeCompatMatrix();

        $this->setPortCoordCache([
            2828 => ['lat' => 51.95, 'lng' => 4.14],
            1873 => ['lat' => 51.27, 'lng' => 4.40],
            9999 => ['lat' => 1.0, 'lng' => 1.0],
        ]);

        $this->search = $this->listing([
            'vessel_type_id' => '1',
            'ports_ids' => '2828',
            'country_ids' => '10',
            'region_ids' => '53',
            'dwt_from' => 50000,
            'dwt_to' => 80000,
            'date_available' => '2026-09-01',
            'last_date_of_operation' => '2026-08-15',
            'light_weight' => 10000,
        ]);
    }

    protected function tearDown(): void
    {
        $this->clearPortCoordCache();
        $this->clearTypeCompatMatrix();
        parent::tearDown();
    }

    private function perfectListing(): object
    {
        return $this->listing([
            'vessel_type_id' => '1',
            'port_id' => '2828',
            'country_id' => '10',
            'region_id' => '53',
            'dwt' => 60000,
            'date_available' => '2026-09-01',
            'last_date_of_operation' => '2026-08-15',
            'light_weight' => 10000,
        ]);
    }

    private function assertFactorMovesScore(string $factor, object $match, object $miss): void
    {
        $settings = $this->settingsWithOnlyWeight($factor);
        $matchResult = SearchScoreEngine::scoreSales($this->search, $match, $settings);
        $missResult = SearchScoreEngine::scoreSales($this->search, $miss, $settings);

        $this->assertArrayHasKey($factor, $matchResult['factors']);
        $this->assertGreaterThan(
            $missResult['score'],
            $matchResult['score'],
            "Factor '{$factor}' should raise score when matching (match={$matchResult['score']}, miss={$missResult['score']})"
        );
    }

    public function test_vessel_type_participates(): void
    {
        $this->assertFactorMovesScore(
            'vessel_type',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['vessel_type_id' => '99']))
        );
    }

    public function test_port_participates(): void
    {
        $this->assertFactorMovesScore(
            'port',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['port_id' => '9999']))
        );
    }

    public function test_country_participates(): void
    {
        $this->assertFactorMovesScore(
            'country',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['country_id' => '99']))
        );
    }

    public function test_region_participates(): void
    {
        $this->assertFactorMovesScore(
            'region',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['region_id' => '99']))
        );
    }

    public function test_dwt_participates(): void
    {
        $this->assertFactorMovesScore(
            'dwt',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['dwt' => 200000]))
        );
    }

    public function test_date_available_participates(): void
    {
        $this->assertFactorMovesScore(
            'date_available',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['date_available' => '2026-12-01']))
        );
    }

    public function test_last_operation_date_participates(): void
    {
        $this->assertFactorMovesScore(
            'last_operation_date',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['last_date_of_operation' => '2025-01-01']))
        );
    }

    public function test_light_weight_participates(): void
    {
        $this->assertFactorMovesScore(
            'light_weight',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['light_weight' => 50000]))
        );
    }

    public function test_distance_participates(): void
    {
        $near = $this->listing(array_merge((array) $this->perfectListing(), ['port_id' => '1873']));
        $far = $this->listing(array_merge((array) $this->perfectListing(), ['port_id' => '9999']));

        $settings = $this->settingsWithOnlyWeight('distance');
        $nearResult = SearchScoreEngine::scoreSales($this->search, $near, $settings);
        $farResult = SearchScoreEngine::scoreSales($this->search, $far, $settings);

        $this->assertGreaterThan(0.5, $nearResult['factors']['distance']);
        $this->assertEqualsWithDelta(0.0, $farResult['factors']['distance'], 0.001);
        $this->assertGreaterThan($farResult['score'], $nearResult['score']);
    }
}
