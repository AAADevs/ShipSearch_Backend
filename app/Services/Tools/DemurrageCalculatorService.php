<?php

namespace App\Services\Tools;

/**
 * Standalone demurrage / despatch calculator (PDF example: 15/24 × rate).
 */
class DemurrageCalculatorService
{
    public function calculate(array $input): array
    {
        $allowedHours = (float) ($input['allowed_hours'] ?? 0);
        $usedHours = (float) ($input['used_hours'] ?? 0);
        $demurrageRate = (float) ($input['demurrage_rate_per_day'] ?? 0);
        $despatchRate = array_key_exists('despatch_rate_per_day', $input)
            ? (float) $input['despatch_rate_per_day']
            : ($demurrageRate / 2);

        $difference = $usedHours - $allowedHours;
        $extraHours = max($difference, 0);
        $savedHours = max(-$difference, 0);

        $demurrage = ($extraHours / 24) * $demurrageRate;
        $despatch = ($savedHours / 24) * $despatchRate;

        return [
            'allowed_hours' => round($allowedHours, 6),
            'used_hours' => round($usedHours, 6),
            'extra_hours' => round($extraHours, 6),
            'saved_hours' => round($savedHours, 6),
            'demurrage_rate_per_day' => $demurrageRate,
            'despatch_rate_per_day' => $despatchRate,
            'demurrage' => round($demurrage, 4),
            'despatch' => round($despatch, 4),
            'result_type' => $extraHours > 0 ? 'demurrage' : ($savedHours > 0 ? 'despatch' : 'on_time'),
        ];
    }
}
