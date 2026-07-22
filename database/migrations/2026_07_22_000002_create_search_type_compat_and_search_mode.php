<?php

use App\Models\CargoType;
use App\Models\SearchSettings;
use App\Models\VesselType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('search_type_compat', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 16); // cargo | vessel
            $table->unsignedInteger('from_type_id');
            $table->unsignedInteger('to_type_id');
            $table->decimal('score', 3, 2)->default(0);
            $table->timestamps();

            $table->unique(['kind', 'from_type_id', 'to_type_id'], 'search_type_compat_unique');
            $table->index(['kind', 'from_type_id']);
            $table->index(['kind', 'to_type_id']);
        });

        $now = now();
        $rows = [];

        foreach (CargoType::query()->pluck('id') as $typeId) {
            $rows[] = [
                'kind' => 'cargo',
                'from_type_id' => (int) $typeId,
                'to_type_id' => (int) $typeId,
                'score' => 1.0,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (VesselType::query()->pluck('id') as $typeId) {
            $rows[] = [
                'kind' => 'vessel',
                'from_type_id' => (int) $typeId,
                'to_type_id' => (int) $typeId,
                'score' => 1.0,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('search_type_compat')->insert($chunk);
        }

        foreach ([1, 2, 3] as $type) {
            $row = DB::table('search_settings')->where('type', $type)->first();
            $defaults = SearchSettings::defaults($type);

            if (!$row) {
                DB::table('search_settings')->insert([
                    'type' => $type,
                    'settings' => json_encode($defaults),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                continue;
            }

            $settings = json_decode($row->settings, true) ?: [];

            // Map legacy scoring_enabled → search_mode when mode is missing.
            if (!isset($settings['search_mode'])) {
                $settings['search_mode'] = !empty($settings['scoring_enabled']) || !array_key_exists('scoring_enabled', $settings)
                    ? 'hybrid'
                    : 'operators_only';
            }

            $merged = array_replace_recursive($defaults, $settings);
            $merged['scoring_enabled'] = ($merged['search_mode'] ?? 'hybrid') !== 'operators_only';

            DB::table('search_settings')->where('type', $type)->update([
                'settings' => json_encode($merged),
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('search_type_compat');

        foreach ([1, 2, 3] as $type) {
            $row = DB::table('search_settings')->where('type', $type)->first();
            if (!$row) {
                continue;
            }

            $settings = json_decode($row->settings, true) ?: [];
            unset(
                $settings['search_mode'],
                $settings['scoring_candidate_limit'],
                $settings['rules']
            );

            DB::table('search_settings')->where('type', $type)->update([
                'settings' => json_encode($settings),
                'updated_at' => now(),
            ]);
        }
    }
};
