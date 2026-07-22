<?php

namespace Tests\Unit\Search;

use App\Services\Search\SearchScoreEngine;
use PHPUnit\Framework\TestCase;

class SearchScoreEngineCargoTest extends TestCase
{
    use SearchScoringTestHelpers;

    private object $search;

    protected function setUp(): void
    {
        parent::setUp();

        $this->clearPortCoordCache();
        $this->clearTypeCompatMatrix();

        // Rotterdam-ish coords for distance tests
        $this->setPortCoordCache([
            2828 => ['lat' => 51.95, 'lng' => 4.14],   // Rotterdam
            1873 => ['lat' => 51.27, 'lng' => 4.40],   // Antwerp ~41 NM
            1884 => ['lat' => 53.55, 'lng' => 9.99],   // Hamburg ~221 NM
            9999 => ['lat' => 1.0, 'lng' => 1.0],      // Far away
        ]);

        $this->search = $this->listing([
            'cargo_type_id' => '1',
            'loading_ports_ids' => '2828',
            'discharge_ports_ids' => '1873',
            'loading_country_ids' => '10',
            'discharge_country_ids' => '20',
            'loading_region_ids' => '53',
            'discharge_region_ids' => '54',
            'laycan_date_from' => '2026-08-01',
            'laycan_date_to' => '2026-08-10',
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
            'cargo_type_id' => '1',
            'loading_port_ids' => '2828',
            'discharge_port_ids' => '1873',
            'loading_country_ids' => '10',
            'discharge_country_ids' => '20',
            'loading_region_ids' => '53',
            'discharge_region_ids' => '54',
            'laycan_date_from' => '2026-08-01',
            'laycan_date_to' => '2026-08-10',
        ]);
    }

    private function assertFactorMovesScore(string $factor, object $match, object $miss): void
    {
        $settings = $this->settingsWithOnlyWeight($factor);
        $matchResult = SearchScoreEngine::scoreCargo($this->search, $match, $settings);
        $missResult = SearchScoreEngine::scoreCargo($this->search, $miss, $settings);

        $this->assertArrayHasKey($factor, $matchResult['factors'], "Factor {$factor} missing from breakdown");
        $this->assertGreaterThan(
            $missResult['score'],
            $matchResult['score'],
            "Factor '{$factor}' should raise score when matching (match={$matchResult['score']}, miss={$missResult['score']})"
        );
        $this->assertGreaterThan(
            $missResult['factors'][$factor],
            $matchResult['factors'][$factor],
            "Factor '{$factor}' value should be higher on match"
        );
    }

    public function test_cargo_type_participates(): void
    {
        $this->assertFactorMovesScore(
            'cargo_type',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['cargo_type_id' => '99']))
        );
    }

    public function test_load_port_participates(): void
    {
        $this->assertFactorMovesScore(
            'load_port',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['loading_port_ids' => '9999']))
        );
    }

    public function test_discharge_port_participates(): void
    {
        $this->assertFactorMovesScore(
            'discharge_port',
            $this->perfectListing(),
            $this->listing(array_merge((array) $this->perfectListing(), ['discharge_port_ids' => '9999']))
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

    public function test_distance_participates(): void
    {
        $near = $this->listing(array_merge((array) $this->perfectListing(), [
            'loading_port_ids' => '1873', // Antwerp near Rotterdam search
        ]));
        $far = $this->listing(array_merge((array) $this->perfectListing(), [
            'loading_port_ids' => '9999',
        ]));

        $settings = $this->settingsWithOnlyWeight('distance');
        $nearResult = SearchScoreEngine::scoreCargo($this->search, $near, $settings);
        $farResult = SearchScoreEngine::scoreCargo($this->search, $far, $settings);

        $this->assertGreaterThan(
            0.5,
            $nearResult['factors']['distance'],
            'Near port should get a strong distance factor'
        );
        $this->assertEqualsWithDelta(
            0.0,
            $farResult['factors']['distance'],
            0.001,
            'Far port should get a zero distance factor'
        );
        $this->assertGreaterThan(
            $farResult['score'],
            $nearResult['score'],
            "Distance factor should score nearer ports higher (near={$nearResult['score']}, far={$farResult['score']})"
        );
    }

    public function test_type_compatibility_matrix_boosts_related_types(): void
    {
        $this->setTypeCompatMatrix('cargo', [
            1 => [1 => 1.0, 2 => 0.8],
            2 => [1 => 0.8, 2 => 1.0],
        ]);

        $settings = $this->settingsWithOnlyWeight('cargo_type', 100, [
            'rules' => ['use_type_compatibility' => true],
        ]);

        $related = $this->listing(array_merge((array) $this->perfectListing(), ['cargo_type_id' => '2']));
        $unrelated = $this->listing(array_merge((array) $this->perfectListing(), ['cargo_type_id' => '99']));

        $relatedScore = SearchScoreEngine::scoreCargo($this->search, $related, $settings);
        $unrelatedScore = SearchScoreEngine::scoreCargo($this->search, $unrelated, $settings);

        $this->assertEqualsWithDelta(0.8, $relatedScore['factors']['cargo_type'], 0.001);
        $this->assertSame(0.0, $unrelatedScore['factors']['cargo_type']);
        $this->assertGreaterThan($unrelatedScore['score'], $relatedScore['score']);
    }

    public function test_combined_weights_produce_mid_score_when_half_match(): void
    {
        $settings = [
            'weights' => [
                'cargo_type' => 50,
                'load_port' => 50,
                'discharge_port' => 0,
                'load_country' => 0,
                'discharge_country' => 0,
                'load_region' => 0,
                'discharge_region' => 0,
                'laycan' => 0,
                'distance' => 0,
            ],
            'tolerances' => $this->baseTolerances(),
            'rules' => ['use_type_compatibility' => false],
        ];

        // type matches, port does not
        $listing = $this->listing([
            'cargo_type_id' => '1',
            'loading_port_ids' => '9999',
            'discharge_port_ids' => '1873',
            'loading_country_ids' => '10',
            'discharge_country_ids' => '20',
            'loading_region_ids' => '53',
            'discharge_region_ids' => '54',
            'laycan_date_from' => '2026-08-01',
            'laycan_date_to' => '2026-08-10',
        ]);

        $result = SearchScoreEngine::scoreCargo($this->search, $listing, $settings);
        $this->assertEqualsWithDelta(50.0, $result['score'], 0.01);
    }
}
