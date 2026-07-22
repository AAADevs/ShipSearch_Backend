<?php

namespace Tests\Unit\Search;

use App\Models\SearchTypeCompat;
use App\Services\Search\SearchScoreEngine;
use ReflectionClass;

trait SearchScoringTestHelpers
{
    protected function baseTolerances(): array
    {
        return [
            'laycan_slack_days' => 7,
            'max_distance_nm' => 500,
            'dwt_over_tolerance_pct' => 15,
        ];
    }

    protected function settingsWithOnlyWeight(string $factor, int $weight = 100, array $extra = []): array
    {
        $allFactors = [
            'cargo_type', 'vessel_type', 'charter_type',
            'load_port', 'discharge_port', 'port',
            'load_country', 'discharge_country', 'country',
            'load_region', 'discharge_region', 'region',
            'laycan', 'dwt', 'date_available', 'last_operation_date',
            'light_weight', 'distance',
        ];

        $weights = [];
        foreach ($allFactors as $key) {
            $weights[$key] = $key === $factor ? $weight : 0;
        }

        return array_replace_recursive([
            'search_mode' => 'hybrid',
            'scoring_enabled' => true,
            'exact_min_score' => 80,
            'similar_min_score' => 40,
            'weights' => $weights,
            'tolerances' => $this->baseTolerances(),
            'rules' => [
                'use_type_compatibility' => false,
                'require_type_compatibility' => false,
                'type_compat_min_score' => 0.25,
            ],
        ], $extra);
    }

    protected function setPortCoordCache(array $map): void
    {
        $ref = new ReflectionClass(SearchScoreEngine::class);
        $prop = $ref->getProperty('portCoordCache');
        $prop->setAccessible(true);
        $prop->setValue(null, $map);
    }

    protected function clearPortCoordCache(): void
    {
        $ref = new ReflectionClass(SearchScoreEngine::class);
        $prop = $ref->getProperty('portCoordCache');
        $prop->setAccessible(true);
        $prop->setValue(null, null);
    }

    protected function setTypeCompatMatrix(string $kind, array $matrix): void
    {
        $ref = new ReflectionClass(SearchTypeCompat::class);
        $prop = $ref->getProperty('matrixCache');
        $prop->setAccessible(true);
        $current = $prop->getValue();
        $current[$kind] = $matrix;
        $prop->setValue(null, $current);
    }

    protected function clearTypeCompatMatrix(): void
    {
        $ref = new ReflectionClass(SearchTypeCompat::class);
        $prop = $ref->getProperty('matrixCache');
        $prop->setAccessible(true);
        $prop->setValue(null, []);
    }

    protected function listing(array $attrs = []): object
    {
        return (object) $attrs;
    }
}
