<?php

namespace App\Services\Tools;

class ScenarioAnalysisService
{
    public function __construct(private readonly VoyageEstimatorService $estimator)
    {
    }

    /**
     * @param  array  $baseline  Full voyage-estimate input
     * @param  array  $scenarios  keyed A/B/C with optional overrides:
     *                            freight_rate, bunker_price_fo_delta, speed_ballast, speed_laden, daily_running_cost
     */
    public function compare(array $baseline, array $scenarios): array
    {
        $results = [];
        $baselineResult = $this->estimator->estimate($baseline);
        $results['baseline'] = [
            'label' => 'Baseline',
            'overrides' => new \stdClass(),
            'result' => $baselineResult,
        ];

        foreach ($scenarios as $key => $overrides) {
            $input = $this->applyOverrides($baseline, (array) $overrides);
            $estimate = $this->estimator->estimate($input);
            $results[(string) $key] = [
                'label' => $overrides['label'] ?? strtoupper((string) $key),
                'overrides' => $overrides,
                'result' => $estimate,
                'delta_vs_baseline' => [
                    'tce' => round(
                        ($estimate['returns']['tce'] ?? 0) - ($baselineResult['returns']['tce'] ?? 0),
                        6
                    ),
                    'voyage_surplus' => round(
                        ($estimate['returns']['voyage_surplus'] ?? 0) - ($baselineResult['returns']['voyage_surplus'] ?? 0),
                        4
                    ),
                    'voyage_days' => round(
                        ($estimate['time_summary']['voyage_days'] ?? 0) - ($baselineResult['time_summary']['voyage_days'] ?? 0),
                        8
                    ),
                    'bunker_cost' => round(
                        ($estimate['bunkers']['total_cost'] ?? 0) - ($baselineResult['bunkers']['total_cost'] ?? 0),
                        4
                    ),
                ],
            ];
        }

        return $results;
    }

    private function applyOverrides(array $baseline, array $overrides): array
    {
        $input = $baseline;

        if (isset($overrides['freight_rate'])) {
            $input['cargo']['freight_rate'] = (float) $overrides['freight_rate'];
        }

        if (isset($overrides['commission'])) {
            $input['cargo']['commission'] = (float) $overrides['commission'];
        }

        if (isset($overrides['daily_running_cost'])) {
            $input['costs']['daily_running_cost'] = (float) $overrides['daily_running_cost'];
        }

        if (isset($overrides['speed_ballast'])) {
            $input['speeds']['ballast'] = (float) $overrides['speed_ballast'];
            $input['compute_days'] = true;
        }

        if (isset($overrides['speed_laden'])) {
            $input['speeds']['laden'] = (float) $overrides['speed_laden'];
            $input['compute_days'] = true;
        }

        // Flat FO price override applied to all legs/ports
        if (isset($overrides['price_fo'])) {
            $price = (float) $overrides['price_fo'];
            foreach ($input['legs'] as $i => $leg) {
                $input['legs'][$i]['price_fo'] = $price;
            }
            foreach ($input['ports'] as $i => $port) {
                $input['ports'][$i]['price_fo'] = $price;
            }
            $input['costs']['idle_price_fo'] = $price;
            $input['costs']['canal_price_fo'] = $price;
            $input['costs']['bad_weather_price_fo'] = $price;
        }

        // Delta on FO price (e.g. +10)
        if (isset($overrides['bunker_price_fo_delta'])) {
            $delta = (float) $overrides['bunker_price_fo_delta'];
            foreach ($input['legs'] as $i => $leg) {
                $input['legs'][$i]['price_fo'] = ((float) ($leg['price_fo'] ?? 0)) + $delta;
            }
            foreach ($input['ports'] as $i => $port) {
                $input['ports'][$i]['price_fo'] = ((float) ($port['price_fo'] ?? 0)) + $delta;
            }
            $input['costs']['idle_price_fo'] = ((float) ($input['costs']['idle_price_fo'] ?? 0)) + $delta;
            $input['costs']['canal_price_fo'] = ((float) ($input['costs']['canal_price_fo'] ?? 0)) + $delta;
            $input['costs']['bad_weather_price_fo'] = ((float) ($input['costs']['bad_weather_price_fo'] ?? 0)) + $delta;
        }

        if (isset($overrides['compute_days'])) {
            $input['compute_days'] = (bool) $overrides['compute_days'];
        }

        return $input;
    }
}
