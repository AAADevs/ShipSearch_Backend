<?php

namespace App\Services\Search;

use App\Models\SearchSettings;
use App\Models\SearchTypeCompat;
use App\Services\Matching\IdSetHelper;

class SearchQueryHelper
{
    /**
     * Build FIND_IN_SET OR fragment for a column from a CSV / array of IDs.
     * Optionally expands IDs via search_type_compat when enabled.
     */
    public static function findInSetQuery(
        string $column,
        $rawIds,
        ?string $compatKind = null,
        array $settings = []
    ): string {
        $ids = IdSetHelper::parse($rawIds);
        if (empty($ids)) {
            return '';
        }

        $mode = SearchSettings::resolveMode($settings);
        $useCompat = !empty($settings['rules']['use_type_compatibility'])
            && $compatKind
            && $mode !== SearchSettings::MODE_OPERATORS_ONLY;

        if ($useCompat) {
            $ids = SearchTypeCompat::expandIds(
                $compatKind,
                $ids,
                (float) ($settings['rules']['type_compat_min_score'] ?? 0.25)
            );
        }

        $parts = [];
        foreach ($ids as $id) {
            $parts[] = ' FIND_IN_SET("' . (int) $id . '" , ' . $column . ') ';
        }

        return implode(' OR ', $parts);
    }

    public static function scoringMeta(array $cfg): array
    {
        $mode = SearchSettings::resolveMode($cfg);

        return [
            'enabled' => $mode !== SearchSettings::MODE_OPERATORS_ONLY,
            'search_mode' => $mode,
            'exact_min_score' => (float) ($cfg['exact_min_score'] ?? 80),
            'similar_min_score' => (float) ($cfg['similar_min_score'] ?? 40),
            'rules' => [
                'use_type_compatibility' => (bool) ($cfg['rules']['use_type_compatibility'] ?? true),
                'require_type_compatibility' => (bool) ($cfg['rules']['require_type_compatibility'] ?? false),
                'type_compat_min_score' => (float) ($cfg['rules']['type_compat_min_score'] ?? 0.25),
            ],
        ];
    }

    public static function candidateLimit(array $cfg): int
    {
        return max(50, min((int) ($cfg['scoring_candidate_limit'] ?? 500), 2000));
    }
}
