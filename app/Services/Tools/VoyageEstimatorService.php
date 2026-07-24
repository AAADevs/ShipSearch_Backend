<?php

namespace App\Services\Tools;

/**
 * Bulker voyage estimate engine aligned with VoyageEstimates.xls (Figure 2 / Blank_Voy).
 */
class VoyageEstimatorService
{
    public function estimate(array $input): array
    {
        $vessel = $input['vessel'] ?? [];
        $speeds = $input['speeds'] ?? [];
        $consumption = $input['consumption'] ?? [];
        $legs = array_values($input['legs'] ?? []);
        $ports = array_values($input['ports'] ?? []);
        $cargo = $input['cargo'] ?? [];
        $costs = $input['costs'] ?? [];
        $computeDays = (bool) ($input['compute_days'] ?? false);

        $sdwat = (float) ($vessel['sdwat'] ?? 0);
        $constants = (float) ($vessel['constants'] ?? 0);
        $bunkersOnboard = (float) ($vessel['bunkers_onboard'] ?? 0);
        $draftFresh = (float) ($vessel['draft_fresh'] ?? 0);
        $dwcc = array_key_exists('dwcc', $vessel)
            ? (float) $vessel['dwcc']
            : $sdwat - $constants - $bunkersOnboard - $draftFresh;

        $speedBallast = (float) ($speeds['ballast'] ?? 0);
        $speedLaden = (float) ($speeds['laden'] ?? 0);

        $cons = [
            'ballast' => [
                'fo' => (float) ($consumption['ballast']['fo'] ?? 0),
                'diesel' => (float) ($consumption['ballast']['diesel'] ?? 0),
            ],
            'laden' => [
                'fo' => (float) ($consumption['laden']['fo'] ?? 0),
                'diesel' => (float) ($consumption['laden']['diesel'] ?? 0),
            ],
            'port' => [
                'fo' => (float) ($consumption['port']['fo'] ?? 0),
                'diesel' => (float) ($consumption['port']['diesel'] ?? 0),
            ],
            'canal' => [
                'fo' => (float) ($consumption['canal']['fo'] ?? 0),
                'diesel' => (float) ($consumption['canal']['diesel'] ?? 0),
            ],
            'bad_weather' => [
                'fo' => (float) ($consumption['bad_weather']['fo'] ?? 0),
                'diesel' => (float) ($consumption['bad_weather']['diesel'] ?? 0),
            ],
        ];

        $legResults = [];
        $ballastDays = 0.0;
        $ladenDays = 0.0;
        $canalDays = 0.0;
        $totalMiles = 0.0;
        $bunkerFoTonnes = 0.0;
        $bunkerDieselTonnes = 0.0;
        $bunkerFoCost = 0.0;
        $bunkerDieselCost = 0.0;

        foreach ($legs as $index => $leg) {
            $miles = (float) ($leg['miles'] ?? 0);
            $mode = strtoupper((string) ($leg['mode'] ?? 'L')); // B | L | C (canal transit)
            $priceFo = (float) ($leg['price_fo'] ?? 0);
            $priceDiesel = (float) ($leg['price_diesel'] ?? 0);

            if ($computeDays || !array_key_exists('days', $leg) || $leg['days'] === null || $leg['days'] === '') {
                if ($mode === 'C') {
                    $days = (float) ($leg['days'] ?? 1);
                } elseif ($mode === 'B') {
                    $days = $speedBallast > 0 ? $miles / ($speedBallast * 24) : 0.0;
                } else {
                    $days = $speedLaden > 0 ? $miles / ($speedLaden * 24) : 0.0;
                }
            } else {
                $days = (float) $leg['days'];
            }

            if ($mode === 'C') {
                $foTpd = $cons['canal']['fo'];
                $dieselTpd = $cons['canal']['diesel'];
                $canalDays += $days;
            } elseif ($mode === 'B') {
                $foTpd = $cons['ballast']['fo'];
                $dieselTpd = $cons['ballast']['diesel'];
                $ballastDays += $days;
                $totalMiles += $miles;
            } else {
                $foTpd = $cons['laden']['fo'];
                $dieselTpd = $cons['laden']['diesel'];
                $ladenDays += $days;
                $totalMiles += $miles;
            }

            $foTonnes = $foTpd * $days;
            $dieselTonnes = $dieselTpd * $days;
            $foCost = $foTonnes * $priceFo;
            $dieselCost = $dieselTonnes * $priceDiesel;

            $bunkerFoTonnes += $foTonnes;
            $bunkerDieselTonnes += $dieselTonnes;
            $bunkerFoCost += $foCost;
            $bunkerDieselCost += $dieselCost;

            $legResults[] = [
                'index' => $index + 1,
                'from' => $leg['from'] ?? null,
                'to' => $leg['to'] ?? null,
                'miles' => $miles,
                'mode' => $mode,
                'days' => round($days, 8),
                'fo_tonnes' => round($foTonnes, 8),
                'diesel_tonnes' => round($dieselTonnes, 8),
                'fo_cost' => round($foCost, 4),
                'diesel_cost' => round($dieselCost, 4),
            ];
        }

        $portResults = [];
        $portDays = 0.0;
        $loadPortCost = 0.0;
        $dischargePortCost = 0.0;
        $topoffPortCost = 0.0;
        $otherPortCost = 0.0;

        foreach ($ports as $port) {
            $days = (float) ($port['days'] ?? 0);
            $cost = (float) ($port['cost'] ?? 0);
            $type = strtoupper((string) ($port['type'] ?? '')); // L T D C
            $priceFo = (float) ($port['price_fo'] ?? 0);
            $priceDiesel = (float) ($port['price_diesel'] ?? ($ports[0]['price_diesel'] ?? 0));

            // Prefer per-port prices; fall back to last leg prices if provided at root
            if ($priceFo <= 0 && !empty($legs)) {
                $last = $legs[count($legs) - 1];
                $priceFo = (float) ($last['price_fo'] ?? 0);
            }
            if ($priceDiesel <= 0 && !empty($legs)) {
                $last = $legs[count($legs) - 1];
                $priceDiesel = (float) ($last['price_diesel'] ?? 0);
            }
            // Explicit port-level override from input costs defaults
            if (isset($port['price_fo'])) {
                $priceFo = (float) $port['price_fo'];
            }
            if (isset($port['price_diesel'])) {
                $priceDiesel = (float) $port['price_diesel'];
            }

            $foTonnes = $cons['port']['fo'] * $days;
            $dieselTonnes = $cons['port']['diesel'] * $days;
            $foCost = $foTonnes * $priceFo;
            $dieselCost = $dieselTonnes * $priceDiesel;

            $bunkerFoTonnes += $foTonnes;
            $bunkerDieselTonnes += $dieselTonnes;
            $bunkerFoCost += $foCost;
            $bunkerDieselCost += $dieselCost;
            $portDays += $days;

            if ($type === 'L') {
                $loadPortCost += $cost;
            } elseif ($type === 'D') {
                $dischargePortCost += $cost;
            } elseif ($type === 'T') {
                $topoffPortCost += $cost;
            } else {
                $otherPortCost += $cost;
            }

            $portResults[] = [
                'name' => $port['name'] ?? null,
                'days' => $days,
                'cost' => $cost,
                'type' => $type,
                'fo_tonnes' => round($foTonnes, 8),
                'diesel_tonnes' => round($dieselTonnes, 8),
                'fo_cost' => round($foCost, 4),
                'diesel_cost' => round($dieselCost, 4),
            ];
        }

        $idleDays = (float) ($costs['idle_days'] ?? 0);
        $badWeatherDays = (float) ($costs['bad_weather_days'] ?? 0);
        $canalDues = (float) ($costs['canal_dues'] ?? 0);
        $extraInsurance = (float) ($costs['extra_insurance'] ?? 0);
        $despatch = (float) ($costs['despatch'] ?? 0);
        $extraCosts = (float) ($costs['extra_costs'] ?? 0);
        $dailyRunningCost = (float) ($costs['daily_running_cost'] ?? 0);
        $demurrageIncome = (float) ($costs['demurrage'] ?? 0);
        $extraIncome = (float) ($costs['extra_income'] ?? 0);
        $freightTaxPct = (float) ($costs['freight_tax_pct'] ?? 0);
        $freightTaxRate = $freightTaxPct > 1 ? $freightTaxPct / 100 : $freightTaxPct;

        // Idle bunkers (port/idle consumption)
        $idlePriceFo = (float) ($costs['idle_price_fo'] ?? 0);
        $idlePriceDiesel = (float) ($costs['idle_price_diesel'] ?? 0);
        if ($idleDays > 0) {
            $idleFo = $cons['port']['fo'] * $idleDays;
            $idleDiesel = $cons['port']['diesel'] * $idleDays;
            $bunkerFoTonnes += $idleFo;
            $bunkerDieselTonnes += $idleDiesel;
            $bunkerFoCost += $idleFo * $idlePriceFo;
            $bunkerDieselCost += $idleDiesel * $idlePriceDiesel;
        }

        // Bad weather bunkers
        if ($badWeatherDays > 0) {
            $bwFo = $cons['bad_weather']['fo'] * $badWeatherDays;
            $bwDiesel = $cons['bad_weather']['diesel'] * $badWeatherDays;
            $bwPriceFo = (float) ($costs['bad_weather_price_fo'] ?? 0);
            $bwPriceDiesel = (float) ($costs['bad_weather_price_diesel'] ?? 0);
            $bunkerFoTonnes += $bwFo;
            $bunkerDieselTonnes += $bwDiesel;
            $bunkerFoCost += $bwFo * $bwPriceFo;
            $bunkerDieselCost += $bwDiesel * $bwPriceDiesel;
        }

        // Separate canal bunker line already counted in legs with mode C.
        // XLS also has idle canal FO when canal days entered under costs without a C leg.
        $extraCanalDays = (float) ($costs['canal_days'] ?? 0);
        if ($extraCanalDays > 0 && $canalDays <= 0) {
            $canalDays += $extraCanalDays;
            $cFo = $cons['canal']['fo'] * $extraCanalDays;
            $cDiesel = $cons['canal']['diesel'] * $extraCanalDays;
            $cPriceFo = (float) ($costs['canal_price_fo'] ?? 0);
            $cPriceDiesel = (float) ($costs['canal_price_diesel'] ?? 0);
            $bunkerFoTonnes += $cFo;
            $bunkerDieselTonnes += $cDiesel;
            $bunkerFoCost += $cFo * $cPriceFo;
            $bunkerDieselCost += $cDiesel * $cPriceDiesel;
        }

        $voyageDays = $ballastDays + $ladenDays + $portDays + $idleDays + $canalDays + $badWeatherDays;

        $bunkerTotalCost = $bunkerFoCost + $bunkerDieselCost;
        $totalCost = $loadPortCost + $dischargePortCost + $topoffPortCost + $otherPortCost
            + $canalDues + $bunkerTotalCost + $extraInsurance + $despatch + $extraCosts;

        $cargoMt = (float) ($cargo['quantity'] ?? 0);
        $topoffMt = (float) ($cargo['topoff_quantity'] ?? 0);
        $freightRate = (float) ($cargo['freight_rate'] ?? 0);
        $topoffRate = (float) ($cargo['topoff_rate'] ?? 0);
        $commissionPct = (float) ($cargo['commission'] ?? 0);
        $commissionRate = $commissionPct > 1 ? $commissionPct / 100 : $commissionPct;

        $grossFreight = ($cargoMt * $freightRate) + ($topoffMt * $topoffRate);
        $grossIncome = $grossFreight + $demurrageIncome + $extraIncome;
        $commissionAmount = $grossIncome * $commissionRate;
        $freightTaxAmount = $grossIncome * $freightTaxRate;
        $netRevenue = $grossIncome - $commissionAmount - $freightTaxAmount;

        $voyageSurplus = $netRevenue - $totalCost;
        $tce = $voyageDays > 0 ? $voyageSurplus / $voyageDays : 0.0;
        $dailyMargin = $tce - $dailyRunningCost;

        // Breakeven freight (approx on main cargo quantity)
        $breakevenFreight = $cargoMt > 0
            ? ($totalCost + $commissionAmount + $freightTaxAmount - $demurrageIncome - $extraIncome - ($topoffMt * $topoffRate)) / $cargoMt
            : 0.0;

        // Sensitivity: +$1 freight rate impact on TCE / surplus
        $rateVarVoyage = $cargoMt * (1 - $commissionRate - $freightTaxRate);
        $rateVarDaily = $voyageDays > 0 ? $rateVarVoyage / $voyageDays : 0.0;

        // Sensitivity: +$10 FO bunker price across all FO tonnes
        $bunkerVarVoyage = $bunkerFoTonnes * 10;
        $bunkerVarDaily = $voyageDays > 0 ? $bunkerVarVoyage / $voyageDays : 0.0;

        // TCE without waiting (idle) time
        $daysWithoutWaiting = max($voyageDays - $idleDays, 0.000001);
        $tceWithoutWaiting = $voyageSurplus / $daysWithoutWaiting;

        return [
            'vessel' => [
                'name' => $vessel['name'] ?? null,
                'sdwat' => $sdwat,
                'constants' => $constants,
                'bunkers_onboard' => $bunkersOnboard,
                'draft_fresh' => $draftFresh,
                'dwcc' => round($dwcc, 4),
            ],
            'time_summary' => [
                'ballast_days' => round($ballastDays, 8),
                'laden_days' => round($ladenDays, 8),
                'port_days' => round($portDays, 8),
                'idle_days' => round($idleDays, 8),
                'canal_days' => round($canalDays, 8),
                'bad_weather_days' => round($badWeatherDays, 8),
                'voyage_days' => round($voyageDays, 8),
                'total_miles' => round($totalMiles, 4),
            ],
            'legs' => $legResults,
            'ports' => $portResults,
            'bunkers' => [
                'fo_tonnes' => round($bunkerFoTonnes, 8),
                'diesel_tonnes' => round($bunkerDieselTonnes, 8),
                'fo_cost' => round($bunkerFoCost, 4),
                'diesel_cost' => round($bunkerDieselCost, 4),
                'total_cost' => round($bunkerTotalCost, 4),
            ],
            'costs' => [
                'load_port_cost' => round($loadPortCost, 4),
                'discharge_port_cost' => round($dischargePortCost, 4),
                'topoff_port_cost' => round($topoffPortCost, 4),
                'other_port_cost' => round($otherPortCost, 4),
                'canal_dues' => round($canalDues, 4),
                'bunkers' => round($bunkerTotalCost, 4),
                'extra_insurance' => round($extraInsurance, 4),
                'despatch' => round($despatch, 4),
                'extra_costs' => round($extraCosts, 4),
                'total_cost' => round($totalCost, 4),
                'daily_running_cost' => round($dailyRunningCost, 4),
            ],
            'revenue' => [
                'gross_freight' => round($grossFreight, 4),
                'demurrage' => round($demurrageIncome, 4),
                'extra_income' => round($extraIncome, 4),
                'gross_income' => round($grossIncome, 4),
                'commission_rate' => $commissionRate,
                'commission_amount' => round($commissionAmount, 4),
                'freight_tax_amount' => round($freightTaxAmount, 4),
                'net_revenue' => round($netRevenue, 4),
            ],
            'returns' => [
                'voyage_surplus' => round($voyageSurplus, 4),
                'voyage_days' => round($voyageDays, 8),
                'tce' => round($tce, 6),
                'daily_running_cost' => round($dailyRunningCost, 4),
                'daily_margin' => round($dailyMargin, 6),
                'breakeven_freight_rate' => round($breakevenFreight, 6),
                'tce_without_waiting' => round($tceWithoutWaiting, 6),
                'rate_variation_daily' => round($rateVarDaily, 6),
                'rate_variation_voyage' => round($rateVarVoyage, 4),
                'bunker_variation_daily' => round($bunkerVarDaily, 6),
                'bunker_variation_voyage' => round($bunkerVarVoyage, 4),
            ],
        ];
    }

    /**
     * Figure 2 Manual sample payload from VoyageEstimates.xls (golden fixture).
     */
    public static function figure2ManualDemoInput(): array
    {
        return [
            'compute_days' => false,
            'vessel' => [
                'name' => 'Panamax',
                'sdwat' => 63000,
                'constants' => 400,
                'bunkers_onboard' => 450,
                'draft_fresh' => 7457,
            ],
            'speeds' => [
                'ballast' => 13,
                'laden' => 13,
            ],
            'consumption' => [
                'ballast' => ['fo' => 26, 'diesel' => 2.5],
                'laden' => ['fo' => 29, 'diesel' => 2.5],
                'port' => ['fo' => 0, 'diesel' => 2.5],
                'canal' => ['fo' => 29, 'diesel' => 0],
                'bad_weather' => ['fo' => 29, 'diesel' => 2.5],
            ],
            'legs' => [
                [
                    'from' => 'Santos', 'to' => 'New Orleans', 'miles' => 5298, 'mode' => 'B', 'days' => 17,
                    'price_fo' => 95, 'price_diesel' => 150,
                ],
                [
                    'from' => 'New Orleans', 'to' => 'Cristobal', 'miles' => 1390, 'mode' => 'L', 'days' => 5,
                    'price_fo' => 95, 'price_diesel' => 150,
                ],
                [
                    'from' => 'Cristobal', 'to' => 'Balboa', 'miles' => 0, 'mode' => 'C', 'days' => 1,
                    'price_fo' => 95, 'price_diesel' => 150,
                ],
                [
                    'from' => 'Balboa', 'to' => 'Los Angeles', 'miles' => 2912, 'mode' => 'L', 'days' => 10,
                    'price_fo' => 95, 'price_diesel' => 150,
                ],
                [
                    'from' => 'Los Angeles', 'to' => 'Yokohama', 'miles' => 4839, 'mode' => 'L', 'days' => 16,
                    'price_fo' => 65, 'price_diesel' => 135,
                ],
            ],
            'ports' => [
                ['name' => 'New Orleans', 'days' => 8, 'cost' => 45000, 'type' => 'L', 'price_fo' => 95, 'price_diesel' => 150],
                ['name' => 'Cristobal', 'days' => 0, 'cost' => 0, 'type' => 'T', 'price_fo' => 95, 'price_diesel' => 150],
                ['name' => 'Balboa', 'days' => 0, 'cost' => 0, 'type' => '', 'price_fo' => 95, 'price_diesel' => 150],
                ['name' => 'Los Angeles', 'days' => 0, 'cost' => 0, 'type' => '', 'price_fo' => 95, 'price_diesel' => 150],
                ['name' => 'Yokohama', 'days' => 8, 'cost' => 55000, 'type' => 'D', 'price_fo' => 65, 'price_diesel' => 135],
            ],
            'cargo' => [
                'quantity' => 54700,
                'freight_rate' => 25,
                'commission' => 0.0375,
                'topoff_quantity' => 0,
                'topoff_rate' => 0,
            ],
            'costs' => [
                'canal_dues' => 70000,
                'extra_costs' => 10000,
                'daily_running_cost' => 4000,
                'idle_days' => 1,
                'idle_price_fo' => 95,
                'idle_price_diesel' => 150,
                // Canal FO already counted via leg mode C; do not double-count canal_days here
                'canal_days' => 0,
                'bad_weather_days' => 0,
            ],
        ];
    }
}
