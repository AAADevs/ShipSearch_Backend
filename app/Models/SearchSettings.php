<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchSettings extends Model
{
    protected $table = 'search_settings';
    protected $fillable = ['type', 'settings'];
    protected $casts = ['settings' => 'array'];

    public static function forType(int $type): array
    {
        $row = static::where('type', $type)->first();
        return $row ? ($row->settings ?? []) : [];
    }
}
