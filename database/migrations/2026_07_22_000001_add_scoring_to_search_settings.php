<?php

use App\Models\SearchSettings;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([1, 2, 3] as $type) {
            $row = DB::table('search_settings')->where('type', $type)->first();
            if (!$row) {
                DB::table('search_settings')->insert([
                    'type' => $type,
                    'settings' => json_encode(SearchSettings::defaults($type)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                continue;
            }

            $settings = json_decode($row->settings, true) ?: [];
            $merged = array_replace_recursive(SearchSettings::defaults($type), $settings);

            DB::table('search_settings')->where('type', $type)->update([
                'settings' => json_encode($merged),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        foreach ([1, 2, 3] as $type) {
            $row = DB::table('search_settings')->where('type', $type)->first();
            if (!$row) {
                continue;
            }

            $settings = json_decode($row->settings, true) ?: [];
            unset(
                $settings['scoring_enabled'],
                $settings['exact_min_score'],
                $settings['similar_min_score'],
                $settings['weights'],
                $settings['tolerances']
            );

            DB::table('search_settings')->where('type', $type)->update([
                'settings' => json_encode($settings),
                'updated_at' => now(),
            ]);
        }
    }
};
