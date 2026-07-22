<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SearchTypeCompat extends Model
{
    protected $table = 'search_type_compat';

    protected $fillable = [
        'kind',
        'from_type_id',
        'to_type_id',
        'score',
    ];

    protected $casts = [
        'score' => 'float',
        'from_type_id' => 'integer',
        'to_type_id' => 'integer',
    ];

    /** @var array<string, array<int, array<int, float>>> */
    private static array $matrixCache = [];

    /**
     * @return array<int, array<int, float>>
     */
    public static function matrix(string $kind): array
    {
        $kind = self::normalizeKind($kind);

        if (isset(self::$matrixCache[$kind])) {
            return self::$matrixCache[$kind];
        }

        self::$matrixCache[$kind] = Cache::remember("search_type_compat_matrix_{$kind}", 3600, function () use ($kind) {
            $matrix = [];
            foreach (static::where('kind', $kind)->get() as $row) {
                $matrix[(int) $row->from_type_id][(int) $row->to_type_id] = (float) $row->score;
            }

            return $matrix;
        });

        return self::$matrixCache[$kind];
    }

    public static function clearCache(?string $kind = null): void
    {
        if ($kind === null) {
            foreach (['cargo', 'vessel'] as $k) {
                unset(self::$matrixCache[$k]);
                Cache::forget("search_type_compat_matrix_{$k}");
            }

            return;
        }

        $kind = self::normalizeKind($kind);
        unset(self::$matrixCache[$kind]);
        Cache::forget("search_type_compat_matrix_{$kind}");
    }

    /**
     * Expand search type IDs with compatible types from the matrix.
     *
     * @param  array<int>  $typeIds
     * @return array<int>
     */
    public static function expandIds(string $kind, array $typeIds, float $minScore = 0.25): array
    {
        $typeIds = array_values(array_unique(array_map('intval', $typeIds)));
        if (empty($typeIds)) {
            return [];
        }

        $matrix = self::matrix($kind);
        $expanded = $typeIds;

        foreach ($typeIds as $fromId) {
            foreach (($matrix[$fromId] ?? []) as $toId => $score) {
                if ((float) $score >= $minScore) {
                    $expanded[] = (int) $toId;
                }
            }

            // Also allow reverse lookups (to → from) so undirected edits still work.
            foreach ($matrix as $otherFrom => $targets) {
                if (isset($targets[$fromId]) && (float) $targets[$fromId] >= $minScore) {
                    $expanded[] = (int) $otherFrom;
                }
            }
        }

        return array_values(array_unique($expanded));
    }

    /**
     * Best pairwise compatibility between two type ID sets.
     *
     * @param  array<int>  $fromIds
     * @param  array<int>  $toIds
     */
    public static function bestScore(string $kind, array $fromIds, array $toIds): float
    {
        if (empty($fromIds) || empty($toIds)) {
            return 0.5;
        }

        $matrix = self::matrix($kind);
        $best = 0.0;

        foreach ($fromIds as $fromId) {
            foreach ($toIds as $toId) {
                if ((int) $fromId === (int) $toId) {
                    $best = max($best, 1.0);
                    continue;
                }

                $forward = $matrix[(int) $fromId][(int) $toId] ?? null;
                $reverse = $matrix[(int) $toId][(int) $fromId] ?? null;
                $pair = max((float) ($forward ?? 0), (float) ($reverse ?? 0));
                $best = max($best, $pair);
            }
        }

        return $best;
    }

    public static function normalizeKind(string $kind): string
    {
        $kind = strtolower(trim($kind));

        return in_array($kind, ['cargo', 'vessel'], true) ? $kind : 'cargo';
    }
}
