<?php

namespace App\Services\Tools;

class QuickCalculatorsService
{
    public const CO2_FACTOR_RESIDUAL_FO = 3.114;
    public const CO2_FACTOR_MGO = 3.206;

    public function voyageDuration(float $distanceNm, float $speedKnots): array
    {
        $seaDays = $speedKnots > 0 ? $distanceNm / ($speedKnots * 24) : 0.0;

        return [
            'distance_nm' => $distanceNm,
            'speed_knots' => $speedKnots,
            'sea_days' => round($seaDays, 6),
            'sea_hours' => round($seaDays * 24, 4),
        ];
    }

    public function bunker(float $consumptionTpd, float $days, float $pricePerTonne): array
    {
        $tonnes = $consumptionTpd * $days;
        $cost = $tonnes * $pricePerTonne;

        return [
            'consumption_tpd' => $consumptionTpd,
            'days' => $days,
            'price_per_tonne' => $pricePerTonne,
            'tonnes' => round($tonnes, 6),
            'cost' => round($cost, 4),
        ];
    }

    public function freight(float $cargoMt, float $ratePerMt): array
    {
        $gross = $cargoMt * $ratePerMt;

        return [
            'cargo_mt' => $cargoMt,
            'rate_per_mt' => $ratePerMt,
            'gross_freight' => round($gross, 4),
        ];
    }

    public function commission(float $freight, float $commissionPct): array
    {
        // Accept either 0.0375 or 3.75 (percent)
        $rate = $commissionPct > 1 ? $commissionPct / 100 : $commissionPct;
        $amount = $freight * $rate;

        return [
            'freight' => $freight,
            'commission_rate' => $rate,
            'commission_amount' => round($amount, 4),
            'net_after_commission' => round($freight - $amount, 4),
        ];
    }

    public function hire(float $hirePerDay, float $days): array
    {
        $total = $hirePerDay * $days;

        return [
            'hire_per_day' => $hirePerDay,
            'days' => $days,
            'hire_cost' => round($total, 4),
        ];
    }

    public function profit(float $revenue, float $expenses): array
    {
        return [
            'revenue' => $revenue,
            'expenses' => $expenses,
            'profit' => round($revenue - $expenses, 4),
        ];
    }

    public function co2(float $fuelTonnes, ?float $emissionFactor = null, string $fuelType = 'residual_fo'): array
    {
        $factor = $emissionFactor ?? (
            $fuelType === 'mgo' ? self::CO2_FACTOR_MGO : self::CO2_FACTOR_RESIDUAL_FO
        );
        $co2 = $fuelTonnes * $factor;

        return [
            'fuel_tonnes' => $fuelTonnes,
            'fuel_type' => $fuelType,
            'emission_factor' => $factor,
            'co2_tonnes' => round($co2, 6),
        ];
    }

    public function tce(float $netVoyageRevenue, float $voyageDays): array
    {
        $tce = $voyageDays > 0 ? $netVoyageRevenue / $voyageDays : 0.0;

        return [
            'net_voyage_revenue' => $netVoyageRevenue,
            'voyage_days' => $voyageDays,
            'tce' => round($tce, 6),
        ];
    }

    public function convertUnits(string $from, string $to, float $value): array
    {
        $key = strtolower($from) . '_to_' . strtolower($to);
        $factors = [
            'mt_to_lt' => 0.9842065276,
            'lt_to_mt' => 1.0160469088,
            'knots_to_kmh' => 1.852,
            'kmh_to_knots' => 1 / 1.852,
            'nm_to_km' => 1.852,
            'km_to_nm' => 1 / 1.852,
            'bbl_to_mt' => 0.1364, // approx for FO; documented as approximate
            'mt_to_bbl' => 1 / 0.1364,
        ];

        if (!isset($factors[$key])) {
            throw new \InvalidArgumentException("Unsupported conversion: {$from} → {$to}");
        }

        $converted = $value * $factors[$key];

        return [
            'from' => $from,
            'to' => $to,
            'value' => $value,
            'converted' => round($converted, 8),
            'factor' => $factors[$key],
        ];
    }
}
