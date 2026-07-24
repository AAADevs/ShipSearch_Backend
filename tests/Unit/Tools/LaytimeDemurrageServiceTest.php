<?php

namespace Tests\Unit\Tools;

use App\Services\Tools\DemurrageCalculatorService;
use App\Services\Tools\LaytimeCalculatorService;
use PHPUnit\Framework\TestCase;

class LaytimeDemurrageServiceTest extends TestCase
{
    public function test_demurrage_pdf_example(): void
    {
        $service = new DemurrageCalculatorService();
        $result = $service->calculate([
            'allowed_hours' => 120,
            'used_hours' => 135,
            'demurrage_rate_per_day' => 18000,
        ]);

        $this->assertEquals(15.0, $result['extra_hours']);
        $this->assertEqualsWithDelta(11250.0, $result['demurrage'], 0.01);
        $this->assertEquals('demurrage', $result['result_type']);
        // default despatch = half demurrage rate
        $this->assertEquals(9000.0, $result['despatch_rate_per_day']);
    }

    public function test_despatch_when_under_allowed(): void
    {
        $service = new DemurrageCalculatorService();
        $result = $service->calculate([
            'allowed_hours' => 120,
            'used_hours' => 96,
            'demurrage_rate_per_day' => 18000,
            'despatch_rate_per_day' => 9000,
        ]);

        $this->assertEquals(24.0, $result['saved_hours']);
        $this->assertEqualsWithDelta(9000.0, $result['despatch'], 0.01);
        $this->assertEquals('despatch', $result['result_type']);
    }

    public function test_laytime_shex_with_rain_stoppage(): void
    {
        $service = new LaytimeCalculatorService();
        $result = $service->calculate([
            'commence_at' => '2026-07-01T14:00:00',
            'complete_at' => '2026-07-07T02:00:00',
            'terms' => ['SHEX', 'WWD'],
            'allowed_hours' => 120,
            'demurrage_rate_per_day' => 18000,
            'despatch_rate_per_day' => 9000,
            'interruptions' => [
                [
                    'start' => '2026-07-03T10:00:00',
                    'end' => '2026-07-03T18:00:00',
                    'reason' => 'rain',
                ],
            ],
        ]);

        $this->assertEqualsWithDelta(132.0, $result['gross_hours'], 0.01);
        $this->assertEqualsWithDelta(100.0, $result['used_laytime_hours'], 0.01);
        $this->assertEquals('despatch', $result['result_type']);
        $this->assertEqualsWithDelta(7500.0, $result['despatch'], 0.01);
    }

    public function test_laytime_from_quantity_and_rate(): void
    {
        $service = new LaytimeCalculatorService();
        $result = $service->calculate([
            'commence_at' => '2026-07-01T00:00:00',
            'complete_at' => '2026-07-03T00:00:00',
            'terms' => 'SHINC',
            'quantity_mt' => 24000,
            'load_rate_tpd' => 10000,
            'demurrage_rate_per_day' => 12000,
        ]);

        // allowed = 24000/10000 * 24 = 57.6 hours; used = 48; despatch
        $this->assertEqualsWithDelta(57.6, $result['allowed_laytime_hours'], 0.01);
        $this->assertEqualsWithDelta(48.0, $result['used_laytime_hours'], 0.01);
        $this->assertEquals('despatch', $result['result_type']);
    }
}
