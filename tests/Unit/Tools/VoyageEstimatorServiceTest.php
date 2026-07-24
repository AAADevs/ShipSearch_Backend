<?php

namespace Tests\Unit\Tools;

use App\Services\Tools\VoyageEstimatorService;
use App\Services\Tools\QuickCalculatorsService;
use App\Services\Tools\ScenarioAnalysisService;
use PHPUnit\Framework\TestCase;

class VoyageEstimatorServiceTest extends TestCase
{
    public function test_figure2_manual_matches_xls_golden_values(): void
    {
        $service = new VoyageEstimatorService();
        $result = $service->estimate(VoyageEstimatorService::figure2ManualDemoInput());

        $this->assertEquals(54693.0, $result['vessel']['dwcc']);
        $this->assertEqualsWithDelta(66.0, $result['time_summary']['voyage_days'], 0.0001);
        $this->assertEqualsWithDelta(17.0, $result['time_summary']['ballast_days'], 0.0001);
        $this->assertEqualsWithDelta(31.0, $result['time_summary']['laden_days'], 0.0001);
        $this->assertEqualsWithDelta(16.0, $result['time_summary']['port_days'], 0.0001);
        $this->assertEqualsWithDelta(1.0, $result['time_summary']['canal_days'], 0.0001);
        $this->assertEqualsWithDelta(1.0, $result['time_summary']['idle_days'], 0.0001);

        $this->assertEqualsWithDelta(1370.0, $result['bunkers']['fo_tonnes'], 0.01);
        $this->assertEqualsWithDelta(162.5, $result['bunkers']['diesel_tonnes'], 0.01);
        $this->assertEqualsWithDelta(139705.0, $result['bunkers']['total_cost'], 0.5);

        $this->assertEqualsWithDelta(1367500.0, $result['revenue']['gross_freight'], 0.01);
        $this->assertEqualsWithDelta(51281.25, $result['revenue']['commission_amount'], 0.01);
        $this->assertEqualsWithDelta(1316218.75, $result['revenue']['net_revenue'], 0.01);

        $this->assertEqualsWithDelta(319705.0, $result['costs']['total_cost'], 0.5);
        $this->assertEqualsWithDelta(996513.75, $result['returns']['voyage_surplus'], 1.0);
        $this->assertEqualsWithDelta(15098.693181818182, $result['returns']['tce'], 0.01);
        $this->assertEqualsWithDelta(11098.693181818182, $result['returns']['daily_margin'], 0.01);
    }

    public function test_quick_tce_and_units(): void
    {
        $quick = new QuickCalculatorsService();
        $tce = $quick->tce(996513.75, 66);
        $this->assertEqualsWithDelta(15098.69318, $tce['tce'], 0.001);

        $nm = $quick->convertUnits('nm', 'km', 1);
        $this->assertEqualsWithDelta(1.852, $nm['converted'], 0.0001);
    }

    public function test_scenario_compare_freight_uplift(): void
    {
        $estimator = new VoyageEstimatorService();
        $scenarios = new ScenarioAnalysisService($estimator);
        $baseline = VoyageEstimatorService::figure2ManualDemoInput();

        $out = $scenarios->compare($baseline, [
            'A' => ['label' => 'Freight +1', 'freight_rate' => 26],
        ]);

        $this->assertGreaterThan(
            $out['baseline']['result']['returns']['tce'],
            $out['A']['result']['returns']['tce']
        );
        $this->assertGreaterThan(0, $out['A']['delta_vs_baseline']['tce']);
    }
}
