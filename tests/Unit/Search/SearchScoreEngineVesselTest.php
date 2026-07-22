<?php

namespace Tests\Unit\Search;

use App\Services\Search\SearchScoreEngine;
use PHPUnit\Framework\TestCase;

class SearchScoreEngineVesselTest extends TestCase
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
            'charter_type_id' => '4',
            'loading_ports_ids' => '2828',
            'discharge_ports_ids' => '1873',
            'loading_country_ids' => '10',
            'discharge_country_ids' => '20',
            'loading_region_ids' => '53',
            'discharge_region_ids' => '54',
            'laycan_date_from' => '2026-08-01',
            'laycan_date_to' => '2026-08-10',
            'dwt_from' => 50000,
            'dwt_to' => 80000,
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
            'charter_type_id' => '4',
            'loading_ports_ids' => '2828',
            'discharge_ports_ids' => '1873',
            'loading_country_ids' => '10',
            'discharge_country_ids' => '20',
            'loading_region_ids' => '53',
            'discharge_region_ids' => '54',
            'laycan_date_from' => '2026-08-01',
            'laycan_date_to' => '2026-08-10',
            'dwt' => 60000,
        ]);
    }

    private function assertFactorMovesScore(string $factor, object $match, object $miss): void
    {
        $settings = $this->settingsWithOnlyWeight($factor);
        $matchResult = SearchScoreEngine::scoreVessel($this->search, $match, $settings);
        $missResult = SearchScoreEngine::scoreVessel($this->search, $miss, $settings);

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

    public function test_charter_type_participates(): void
    {
        $this->assertFactorMovesScore(
            'charter_type',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['charter_type_id' => '99']))
        );
    }

    public function test_load_port_participates(): void
    {
        $this->assertFactorMovesScore(
            'load_port',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['loading_ports_ids' => '9999']))
        );
    }

    public function test_discharge_port_participates(): void
    {
        $this->assertFactorMovesScore(
            'discharge_port',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['discharge_ports_ids' => '9999']))
        );
    }

    public function test_load_country_participates(): void
    {
        $this->assertFactorMovesScore(
            'load_country',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['loading_country_ids' => '99']))
        );
    }

    public function test_discharge_country_participates(): void
    {
        $this->assertFactorMovesScore(
            'discharge_country',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['discharge_country_ids' => '99']))
        );
    }

    public function test_load_region_participates(): void
    {
        $this->assertFactorMovesScore(
            'load_region',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['loading_region_ids' => '99']))
        );
    }

    public function test_discharge_region_participates(): void
    {
        $this->assertFactorMovesScore(
            'discharge_region',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['discharge_region_ids' => '99']))
        );
    }

    public function test_laycan_participates(): void
    {
        $this->assertFactorMovesScore(
            'laycan',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), [
                'laycan_date_from' => '2026-12-01',
                'laycan_date_to' => '2026-12-10',
            ]))
        );
    }

    public function test_dwt_participates(): void
    {
        $this->assertFactorMovesScore(
            'dwt',
            $this->perfectListing(), // 60000 in range
            $this->listing(array_merge((array) $this->perfectListing(), ['dwt' => 200000])) // far outside
        );
    }

    public function test_distance_participates(): void
    {
        $near = $this->listing(array_merge((array) $this->perfectListing(), ['loading_ports_ids' => '1873']));
        $far = $this->listing(array_merge((array) $this->perfectListing(), ['loading_ports_ids' => '9999']));

        $settings = $this->settingsWithOnlyWeight('distance');
        $nearResult = SearchScoreEngine::scoreVessel($this->search, $near, $settings);
        $farResult = SearchScoreEngine::scoreVessel($this->search, $far, $settings);

        $this->assertGreaterThan(0.5, $nearResult['factors']['distance']);
        $this->assertEqualsWithDelta(0.0, $farResult['factors']['distance'], 0.001);
        $this->assertGreaterThan($farResult['score'], $nearResult['score']);
    }
}
