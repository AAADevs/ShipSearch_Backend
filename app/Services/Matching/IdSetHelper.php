<?php

namespace App\Services\Matching;

class IdSetHelper
{
  public static function parse(?string $csv): array
  {
    if ($csv === null || $csv === '' || $csv === '0') {
      return [];
    }

    return array_values(array_unique(array_filter(array_map('intval', explode(',', $csv)))));
  }

  public static function jaccard(array $a, array $b): float
  {
    if (empty($a) && empty($b)) {
      return 0.0;
    }

    $intersection = count(array_intersect($a, $b));
    if ($intersection === 0) {
      return 0.0;
    }

    $union = count(array_unique(array_merge($a, $b)));

    return $union > 0 ? $intersection / $union : 0.0;
  }

  public static function buildFindInSetClause(string $column, array $ids): string
  {
    if (empty($ids)) {
      return '';
    }

    $parts = [];
    foreach ($ids as $id) {
      $parts[] = 'FIND_IN_SET("' . (int) $id . '", ' . $column . ')';
    }

    return '(' . implode(' OR ', $parts) . ')';
  }

  public static function buildOverlapWhere(array $fieldIdsMap): string
  {
    $clauses = [];
    foreach ($fieldIdsMap as $column => $ids) {
      $clause = self::buildFindInSetClause($column, $ids);
      if ($clause !== '') {
        $clauses[] = $clause;
      }
    }

    if (empty($clauses)) {
      return '1=0';
    }

    return '(' . implode(' OR ', $clauses) . ')';
  }
}
