<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function defaultSettings(): array
    {
        return [
            'enabled' => true,
            'min_score' => 40,
            'max_results' => 50,
            'config_version' => 1,
            'weights' => [
                'load_port' => 25,
                'discharge_port' => 20,
                'load_country' => 8,
                'discharge_country' => 8,
                'load_region' => 4,
                'discharge_region' => 4,
                'laycan' => 15,
                'dwt_quantity' => 15,
                'cargo_vessel_type' => 20,
                'charter_type' => 3,
                'distance' => 8,
            ],
            'tolerances' => [
                'laycan_slack_days' => 7,
                'dwt_over_tolerance_pct' => 15,
                'dwt_min_utilisation_pct' => 50,
                'max_distance_nm' => 500,
            ],
            'rules' => [
                'require_type_compatibility' => true,
                'require_active_laycan' => true,
                'exclude_same_company' => false,
            ],
        ];
    }

    public function up(): void
    {
        Schema::create('matching_settings', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('type')->unique()->comment('1=cargo_to_vessel, 2=vessel_to_cargo');
            $table->json('settings');
            $table->timestamps();
        });

        $defaults = $this->defaultSettings();
        $now = now();

        DB::table('matching_settings')->insert([
            [
                'type' => 1,
                'settings' => json_encode($defaults),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 2,
                'settings' => json_encode($defaults),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('matching_settings');
    }
};
