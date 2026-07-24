<?php

namespace App\Services\Tools;

use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Laytime calculator for common dry-bulk charter-party terms.
 *
 * Supported terms (combinable):
 * - SHINC: Sundays & Holidays Included (clock runs)
 * - SHEX: Sundays & Holidays Excluded
 * - WWD: Weather Working Days (exclude weather/rain interruptions)
 * - WIBON / WIFPON / CQD: recorded as flags/notes (CQD skips fixed allowed time)
 */
class LaytimeCalculatorService
{
    public function calculate(array $input): array
    {
        $terms = $this->normalizeTerms($input['terms'] ?? ['SHINC']);
        $commence = $this->parseTime($input['commence_at'] ?? null, 'commence_at');
        $complete = $this->parseTime($input['complete_at'] ?? null, 'complete_at');

        if ($complete->lessThanOrEqualTo($commence)) {
            throw new InvalidArgumentException('complete_at must be after commence_at');
        }

        $grossHours = $commence->diffInSeconds($complete) / 3600;

        $interruptions = $this->normalizeInterruptions($input['interruptions'] ?? [], $commence, $complete);
        $holidays = array_values(array_filter(array_map('strval', $input['holidays'] ?? [])));

        $excluded = [];

        // Explicit interruptions
        foreach ($interruptions as $item) {
            $reason = strtolower((string) ($item['reason'] ?? 'other'));
            $isWeather = in_array($reason, ['rain', 'weather', 'wwd'], true);

            // Under non-WWD terms, weather stoppages still typically count as stoppages when logged on SOF.
            // Under SHINC/SHEX without WWD we still honour explicit SOF stoppages.
            $excluded[] = [
                'type' => 'interruption',
                'reason' => $reason,
                'start' => $item['start']->toIso8601String(),
                'end' => $item['end']->toIso8601String(),
                'hours' => round($item['hours'], 6),
                'applies' => true,
            ];
        }

        // SHEX: exclude Sundays (and holidays if provided)
        if (in_array('SHEX', $terms, true)) {
            foreach ($this->sundayRanges($commence, $complete) as $range) {
                $hours = $range['start']->diffInSeconds($range['end']) / 3600;
                if ($hours <= 0) {
                    continue;
                }
                $excluded[] = [
                    'type' => 'sunday',
                    'reason' => 'sunday',
                    'start' => $range['start']->toIso8601String(),
                    'end' => $range['end']->toIso8601String(),
                    'hours' => round($hours, 6),
                    'applies' => true,
                ];
            }

            foreach ($this->holidayRanges($commence, $complete, $holidays) as $range) {
                $hours = $range['start']->diffInSeconds($range['end']) / 3600;
                if ($hours <= 0) {
                    continue;
                }
                $excluded[] = [
                    'type' => 'holiday',
                    'reason' => 'holiday',
                    'start' => $range['start']->toIso8601String(),
                    'end' => $range['end']->toIso8601String(),
                    'hours' => round($hours, 6),
                    'applies' => true,
                ];
            }
        }

        // Merge overlapping excluded intervals so Sunday ∩ rain is not double-counted
        $mergedHours = $this->mergedExcludedHours($excluded, $commence, $complete);
        $usedHours = max($grossHours - $mergedHours, 0);

        $allowed = $this->resolveAllowedHours($input, $terms);
        $timeSavedHours = $allowed['hours'] - $usedHours; // positive = despatch, negative = demurrage

        $demurrageRate = (float) ($input['demurrage_rate_per_day'] ?? 0);
        $despatchRate = array_key_exists('despatch_rate_per_day', $input)
            ? (float) $input['despatch_rate_per_day']
            : ($demurrageRate / 2);

        $demurrageAmount = 0.0;
        $despatchAmount = 0.0;
        $extraHours = 0.0;
        $savedHours = 0.0;

        if (!($allowed['cqd'] ?? false)) {
            if ($usedHours > $allowed['hours']) {
                $extraHours = $usedHours - $allowed['hours'];
                $demurrageAmount = ($extraHours / 24) * $demurrageRate;
            } elseif ($usedHours < $allowed['hours']) {
                $savedHours = $allowed['hours'] - $usedHours;
                $despatchAmount = ($savedHours / 24) * $despatchRate;
            }
        }

        return [
            'terms' => $terms,
            'flags' => [
                'wibon' => (bool) ($input['wibon'] ?? false),
                'wifpon' => (bool) ($input['wifpon'] ?? false),
                'cqd' => (bool) ($allowed['cqd'] ?? false),
            ],
            'nor_at' => isset($input['nor_at']) ? Carbon::parse($input['nor_at'])->toIso8601String() : null,
            'commence_at' => $commence->toIso8601String(),
            'complete_at' => $complete->toIso8601String(),
            'gross_hours' => round($grossHours, 6),
            'excluded_hours' => round($mergedHours, 6),
            'excluded_breakdown' => $excluded,
            'allowed_laytime_hours' => round((float) $allowed['hours'], 6),
            'allowed_laytime_source' => $allowed['source'],
            'used_laytime_hours' => round($usedHours, 6),
            'time_saved_hours' => round($timeSavedHours, 6),
            'extra_hours' => round($extraHours, 6),
            'saved_hours' => round($savedHours, 6),
            'demurrage_rate_per_day' => $demurrageRate,
            'despatch_rate_per_day' => $despatchRate,
            'demurrage' => round($demurrageAmount, 4),
            'despatch' => round($despatchAmount, 4),
            'result_type' => $allowed['cqd'] ?? false
                ? 'cqd'
                : ($demurrageAmount > 0 ? 'demurrage' : ($despatchAmount > 0 ? 'despatch' : 'on_time')),
        ];
    }

    private function resolveAllowedHours(array $input, array $terms): array
    {
        if (in_array('CQD', $terms, true) || !empty($input['cqd'])) {
            return ['hours' => 0.0, 'source' => 'cqd', 'cqd' => true];
        }

        if (isset($input['allowed_hours']) && $input['allowed_hours'] !== '' && $input['allowed_hours'] !== null) {
            return [
                'hours' => (float) $input['allowed_hours'],
                'source' => 'allowed_hours',
                'cqd' => false,
            ];
        }

        $qty = (float) ($input['quantity_mt'] ?? 0);
        $rate = (float) ($input['load_rate_tpd'] ?? 0);
        if ($qty > 0 && $rate > 0) {
            return [
                'hours' => ($qty / $rate) * 24,
                'source' => 'quantity_mt / load_rate_tpd',
                'cqd' => false,
            ];
        }

        throw new InvalidArgumentException('Provide allowed_hours or quantity_mt + load_rate_tpd (unless CQD).');
    }

    private function normalizeTerms(mixed $terms): array
    {
        if (is_string($terms)) {
            $terms = preg_split('/[\s,|\/]+/', strtoupper($terms)) ?: [];
        }

        $terms = array_values(array_unique(array_filter(array_map(
            fn ($t) => strtoupper(trim((string) $t)),
            (array) $terms
        ))));

        if (!$terms) {
            $terms = ['SHINC'];
        }

        // SHEX and SHINC conflict — SHEX wins if both present
        if (in_array('SHEX', $terms, true) && in_array('SHINC', $terms, true)) {
            $terms = array_values(array_filter($terms, fn ($t) => $t !== 'SHINC'));
        }

        return $terms;
    }

    private function parseTime(mixed $value, string $field): Carbon
    {
        if (empty($value)) {
            throw new InvalidArgumentException("{$field} is required");
        }

        return Carbon::parse($value);
    }

    private function normalizeInterruptions(array $items, Carbon $commence, Carbon $complete): array
    {
        $out = [];
        foreach ($items as $item) {
            if (empty($item['start']) || empty($item['end'])) {
                continue;
            }
            $start = Carbon::parse($item['start'])->max($commence);
            $end = Carbon::parse($item['end'])->min($complete);
            if ($end->lessThanOrEqualTo($start)) {
                continue;
            }
            $out[] = [
                'start' => $start,
                'end' => $end,
                'hours' => $start->diffInSeconds($end) / 3600,
                'reason' => $item['reason'] ?? 'other',
            ];
        }

        return $out;
    }

    private function sundayRanges(Carbon $commence, Carbon $complete): array
    {
        $ranges = [];
        $cursor = $commence->copy()->startOfDay();
        while ($cursor->lessThan($complete)) {
            if ((int) $cursor->dayOfWeek === Carbon::SUNDAY) {
                $dayStart = $cursor->copy();
                $dayEnd = $cursor->copy()->addDay(); // exclusive midnight next day
                $start = $dayStart->max($commence);
                $end = $dayEnd->min($complete);
                if ($end->greaterThan($start)) {
                    $ranges[] = ['start' => $start, 'end' => $end];
                }
            }
            $cursor->addDay();
        }

        return $ranges;
    }

    private function holidayRanges(Carbon $commence, Carbon $complete, array $holidays): array
    {
        $ranges = [];
        foreach ($holidays as $day) {
            $dayStart = Carbon::parse($day)->startOfDay();
            $dayEnd = $dayStart->copy()->addDay();
            $start = $dayStart->max($commence);
            $end = $dayEnd->min($complete);
            if ($end->greaterThan($start)) {
                $ranges[] = ['start' => $start, 'end' => $end];
            }
        }

        return $ranges;
    }

    private function mergedExcludedHours(array $excluded, Carbon $commence, Carbon $complete): float
    {
        $intervals = [];
        foreach ($excluded as $item) {
            if (empty($item['applies'])) {
                continue;
            }
            $intervals[] = [
                Carbon::parse($item['start'])->max($commence),
                Carbon::parse($item['end'])->min($complete),
            ];
        }

        if (!$intervals) {
            return 0.0;
        }

        usort($intervals, fn ($a, $b) => $a[0]->timestamp <=> $b[0]->timestamp);

        $merged = [];
        foreach ($intervals as [$start, $end]) {
            if ($end->lessThanOrEqualTo($start)) {
                continue;
            }
            if (!$merged) {
                $merged[] = [$start, $end];
                continue;
            }
            $lastIdx = count($merged) - 1;
            if ($start->lessThanOrEqualTo($merged[$lastIdx][1])) {
                if ($end->greaterThan($merged[$lastIdx][1])) {
                    $merged[$lastIdx][1] = $end;
                }
            } else {
                $merged[] = [$start, $end];
            }
        }

        $hours = 0.0;
        foreach ($merged as [$start, $end]) {
            $hours += $start->diffInSeconds($end) / 3600;
        }

        return $hours;
    }
}
